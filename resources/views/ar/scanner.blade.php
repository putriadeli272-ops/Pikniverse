@extends('layouts.app')

@section('title', 'AR Spot Finder & Picnic Simulator - Pikniverse')

@push('styles')
<style>
    /* AR Scanner Viewport Styles */
    .ar-viewport {
        position: relative;
        width: 100%;
        height: calc(100vh - 80px);
        min-height: 580px;
        background-color: #0c0f0a;
        overflow: hidden;
    }

    /* Scanning Laser Animation */
    @keyframes scanLaser {
        0% { top: 10%; opacity: 0.1; }
        50% { opacity: 0.9; }
        100% { top: 90%; opacity: 0.1; }
    }

    .laser-line {
        position: absolute;
        left: 5%;
        right: 5%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #22c55e, #10b981, #22c55e, transparent);
        box-shadow: 0 0 15px rgba(34, 197, 94, 0.8), 0 0 30px rgba(34, 197, 94, 0.4);
        animation: scanLaser 3s ease-in-out infinite alternate;
        pointer-events: none;
        z-index: 20;
    }

    /* Reticle Corner Brackets */
    .reticle-corner {
        position: absolute;
        width: 24px;
        height: 24px;
        border-color: #22c55e;
        pointer-events: none;
    }

    /* Floating AR Pin Pulse */
    @keyframes arPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(194, 65, 12, 0.7); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(194, 65, 12, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(194, 65, 12, 0); }
    }

    .ar-pin-pulse {
        animation: arPulse 2s infinite ease-in-out;
    }

    /* Virtual Prop in AR View */
    .virtual-prop {
        cursor: grab;
        touch-action: none;
        user-select: none;
    }

    .virtual-prop:active {
        cursor: grabbing;
    }
</style>
@endpush

@section('content')
<div x-data="arScanner()" x-init="init()" class="relative w-full bg-stone-900 text-white select-none">

    <!-- AR VIEWPORT CONTAINER -->
    <div class="ar-viewport flex flex-col justify-between" id="arContainer">
        
        <!-- Live Camera Video Feed -->
        <video id="arVideo" playsinline autoplay muted 
               class="absolute inset-0 w-full h-full object-cover z-0 transition-opacity duration-500"
               :class="{ 'opacity-100': !isSimulation && cameraReady, 'opacity-0': isSimulation || !cameraReady }"></video>
        
        <!-- Simulation Background Image (Fallback / Demo Mode / Camera Loading) -->
        <div id="simulatedBg" 
             class="absolute inset-0 w-full h-full bg-cover bg-center z-0 transition-all duration-700"
             :style="`background-image: url('${currentSimBg}'); filter: brightness(${simBrightness}%);`"
             x-show="isSimulation || !cameraReady"></div>

        <!-- Friendly Notice if Camera is blocked or unavailable -->
        <div x-show="cameraError && isSimulation" x-cloak
             class="absolute top-24 left-1/2 -translate-x-1/2 z-40 px-4 py-2 rounded-2xl bg-stone-900/90 border border-amber-500/50 text-amber-200 text-xs backdrop-blur-md shadow-xl flex items-center gap-2 pointer-events-auto max-w-sm text-center">
            <i class="fa-solid fa-triangle-exclamation text-amber-400 shrink-0"></i>
            <span class="text-[11px] leading-tight">Kamera belum aktif / tidak terdeteksi. Beralih ke <strong>Mode Simulasi</strong>.</span>
            <button @click="startCamera()" class="underline font-bold text-white shrink-0 ml-1">Coba Kamera</button>
        </div>

        <!-- Hidden Canvas for Lighting & Color Processing -->
        <canvas id="analysisCanvas" class="hidden"></canvas>

        <!-- Scanning Laser Line Overlay (Warna Menyesuaikan Skor AI Real-time) -->
        <div class="laser-line" 
             x-show="isScanning"
             :style="`background: linear-gradient(90deg, transparent, ${spotScore < 60 ? '#f43f5e' : (spotScore < 80 ? '#f59e0b' : '#10b981')}, transparent); box-shadow: 0 0 15px ${spotScore < 60 ? 'rgba(244,63,94,0.8)' : (spotScore < 80 ? 'rgba(245,158,11,0.8)' : 'rgba(16,185,129,0.8)')};`"></div>

        <!-- Reticle Grid & Framing Brackets -->
        <div class="absolute inset-8 sm:inset-16 pointer-events-none z-10 border border-white/20 rounded-3xl" x-show="isScanning">
            <div class="reticle-corner top-0 left-0 border-t-4 border-l-4 rounded-tl-xl transition-colors duration-300"
                 :style="`border-color: ${spotScore < 60 ? '#f43f5e' : (spotScore < 80 ? '#f59e0b' : '#10b981')}`"></div>
            <div class="reticle-corner top-0 right-0 border-t-4 border-r-4 rounded-tr-xl transition-colors duration-300"
                 :style="`border-color: ${spotScore < 60 ? '#f43f5e' : (spotScore < 80 ? '#f59e0b' : '#10b981')}`"></div>
            <div class="reticle-corner bottom-0 left-0 border-b-4 border-l-4 rounded-bl-xl transition-colors duration-300"
                 :style="`border-color: ${spotScore < 60 ? '#f43f5e' : (spotScore < 80 ? '#f59e0b' : '#10b981')}`"></div>
            <div class="reticle-corner bottom-0 right-0 border-b-4 border-r-4 rounded-br-xl transition-colors duration-300"
                 :style="`border-color: ${spotScore < 60 ? '#f43f5e' : (spotScore < 80 ? '#f59e0b' : '#10b981')}`"></div>
            
            <!-- Center Crosshair -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-12 h-12 border rounded-full flex items-center justify-center transition-colors duration-300"
                     :style="`border-color: ${spotScore < 60 ? 'rgba(244,63,94,0.5)' : (spotScore < 80 ? 'rgba(245,158,11,0.5)' : 'rgba(16,185,129,0.5)')}`">
                    <div class="w-2.5 h-2.5 rounded-full animate-ping"
                         :class="spotScore < 60 ? 'bg-rose-500' : (spotScore < 80 ? 'bg-amber-400' : 'bg-emerald-400')"></div>
                </div>
            </div>
        </div>

        <!-- TOP BAR & LIVE HUD (Docked at Top, Bebas Tumpukan di Tengah) -->
        <div class="relative z-30 flex flex-col items-center">
            
            <!-- Top Navigation & Controls Bar -->
            <div class="w-full p-4 sm:p-5 flex items-center justify-between bg-gradient-to-b from-stone-950/90 via-stone-950/60 to-transparent">
                <!-- Left: Back Button & Mode Status -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="p-2.5 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white transition-all shadow-md">
                        <i class="fa-solid fa-arrow-left text-sm"></i>
                    </a>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="inline-block w-2.5 h-2.5 rounded-full animate-pulse"
                                  :class="spotScore < 60 ? 'bg-rose-500' : (spotScore < 80 ? 'bg-amber-400' : 'bg-emerald-500')"></span>
                            <h1 class="font-bold text-sm sm:text-base tracking-wide flex items-center gap-1.5">
                                <span>Pikniverse AR Spot Finder</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold uppercase transition-colors"
                                      :class="spotScore < 60 ? 'bg-rose-600 text-white' : (spotScore < 80 ? 'bg-amber-500 text-stone-950' : 'bg-emerald-500 text-stone-950')">AI Cam</span>
                            </h1>
                        </div>
                        <p class="text-[11px] text-stone-300 hidden sm:block">Arahkan kamera ke area piknik untuk analisis otomatis</p>
                    </div>
                </div>

                <!-- Right: Camera Controls & Simulation Toggle -->
                <div class="flex items-center gap-2">
                    <!-- Toggle Simulation vs Real Camera -->
                    <button @click="toggleSimulationMode()" 
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all backdrop-blur-md flex items-center gap-1.5 border shadow-sm"
                            :class="isSimulation ? 'bg-amber-500/80 border-amber-400 text-stone-950' : 'bg-white/15 border-white/20 text-white hover:bg-white/25'">
                        <i class="fa-solid" :class="isSimulation ? 'fa-wand-magic-sparkles' : 'fa-camera'"></i>
                        <span class="hidden sm:inline" x-text="isSimulation ? 'Mode Demo / Simulasi' : 'Kamera Langsung'"></span>
                    </button>

                    <!-- Switch Camera (Front/Rear) -->
                    <button @click="switchCamera()" x-show="!isSimulation && hasMultipleCameras" 
                            class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white text-xs border border-white/20 shadow-sm"
                            title="Balik Kamera">
                        <i class="fa-solid fa-camera-rotate"></i>
                    </button>

                    <!-- Toggle AR Pins Visibility -->
                    <button @click="showPins = !showPins" 
                            class="p-2.5 rounded-xl backdrop-blur-md text-xs border transition-colors shadow-sm"
                            :class="showPins ? 'bg-emerald-500/90 border-emerald-400 text-stone-950 font-bold' : 'bg-white/10 border-white/20 text-white'"
                            title="Tampilkan / Sembunyikan Pin AR">
                        <i class="fa-solid fa-location-dot"></i>
                    </button>

                    <!-- Help Info Modal Trigger -->
                    <button @click="showHelpModal = true" 
                            class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white text-xs border border-white/20 shadow-sm"
                            title="Panduan Fitur AR">
                        <i class="fa-solid fa-circle-question"></i>
                    </button>
                </div>
            </div>

            <!-- Unified AR Telemetry HUD Capsule (Rapi di Bagian Atas, Tidak Menutupi Tengah Layar) -->
            <div class="px-3 sm:px-4 py-1.5 rounded-full bg-stone-950/85 backdrop-blur-md border border-white/20 shadow-xl flex items-center gap-2.5 sm:gap-5 text-xs pointer-events-auto transition-all">
                <!-- Live Spot Score -->
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center font-extrabold text-[11px] transition-colors shadow-xs"
                         :class="spotScore < 60 ? 'bg-rose-500 text-white' : (spotScore < 80 ? 'bg-amber-400 text-stone-950 font-black' : 'bg-emerald-500 text-stone-950 font-black')"
                         x-text="spotScore + '%'">
                        50%
                    </div>
                    <div class="text-left">
                        <span class="text-[9px] uppercase tracking-wider text-stone-400 font-bold block leading-none">Skor Kelayakan</span>
                        <span class="text-xs font-extrabold leading-tight transition-colors" 
                              :class="spotScore < 60 ? 'text-rose-400' : (spotScore < 80 ? 'text-amber-300' : 'text-emerald-400')"
                              x-text="spotRatingLabel">Menganalisis...</span>
                    </div>
                </div>

                <div class="w-px h-4 bg-white/20"></div>

                <!-- Pencahayaan -->
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="text-sm" x-text="lightingIcon">☀️</span>
                    <div class="text-left">
                        <span class="text-[9px] uppercase tracking-wider text-stone-400 font-bold block leading-none">Cahaya</span>
                        <span class="text-xs font-bold leading-tight" :class="lightingColorClass" x-text="lightingStatusText">Membaca...</span>
                    </div>
                </div>

                <div class="w-px h-4 bg-white/20"></div>

                <!-- Kerataan Tanah -->
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <i class="fa-solid fa-compass-drafting text-brand-400 text-xs"></i>
                    <div class="text-left">
                        <span class="text-[9px] uppercase tracking-wider text-stone-400 font-bold block leading-none">Tanah</span>
                        <span class="text-xs text-stone-200 font-bold leading-tight" x-text="surfaceStatusText">Datar (1.0°)</span>
                    </div>
                </div>
            </div>

            <!-- Live Dynamic Spot Assessment Notification Banner (Pemberitahuan Otomatis Saat Spot Cocok/Tidak Cocok) -->
            <div class="mt-2.5 px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-2xl border backdrop-blur-md shadow-2xl flex items-center gap-3 max-w-lg w-[92%] sm:w-full transition-all duration-300 pointer-events-auto"
                 :class="{
                     'bg-rose-950/90 border-rose-500/70 text-rose-100 shadow-rose-950/60': spotScore < 60,
                     'bg-amber-950/90 border-amber-500/70 text-amber-100 shadow-amber-950/60': spotScore >= 60 && spotScore < 80,
                     'bg-emerald-950/90 border-emerald-500/70 text-emerald-100 shadow-emerald-950/60': spotScore >= 80
                 }">
                <!-- Status Icon -->
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl flex items-center justify-center font-bold text-xs shrink-0 shadow-sm transition-colors"
                     :class="{
                         'bg-rose-500 text-white animate-pulse': spotScore < 60,
                         'bg-amber-500 text-stone-950': spotScore >= 60 && spotScore < 80,
                         'bg-emerald-500 text-stone-950': spotScore >= 80
                     }">
                    <i class="fa-solid" :class="{
                        'fa-triangle-exclamation': spotScore < 60,
                        'fa-circle-info': spotScore >= 60 && spotScore < 80,
                        'fa-circle-check': spotScore >= 80
                    }"></i>
                </div>

                <!-- Text Feedback -->
                <div class="text-left flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] sm:text-xs font-black uppercase tracking-wider"
                              :class="{
                                  'text-rose-300': spotScore < 60,
                                  'text-amber-300': spotScore >= 60 && spotScore < 80,
                                  'text-emerald-300': spotScore >= 80
                              }"
                              x-text="spotStatusTitle"></span>
                        
                        <span class="text-[10px] font-black px-2 py-0.2 rounded-full"
                              :class="{
                                  'bg-rose-500/30 text-rose-200 border border-rose-400/40': spotScore < 60,
                                  'bg-amber-500/30 text-amber-200 border border-amber-400/40': spotScore >= 60 && spotScore < 80,
                                  'bg-emerald-500/30 text-emerald-200 border border-emerald-400/40': spotScore >= 80
                              }"
                              x-text="spotScore + '% Cocok'"></span>
                    </div>
                    <p class="text-[10px] sm:text-[11px] leading-tight mt-0.5 opacity-90 line-clamp-2 font-medium" x-text="spotNotificationMessage"></p>
                </div>
            </div>

            <!-- SIMULATION BACKGROUND SWITCHER (Shown only when in Simulation Mode) -->
            <div x-show="isSimulation" 
                 x-transition 
                 class="mt-2 px-4 py-1.5 rounded-2xl bg-stone-950/85 backdrop-blur-md border border-amber-500/30 flex items-center gap-2 text-xs shadow-lg">
                <span class="text-amber-400 font-bold text-[11px] uppercase mr-1 flex items-center gap-1">
                    <i class="fa-solid fa-mountain-sun"></i> Uji Coba:
                </span>
                <template x-for="(bg, idx) in simulationBgs" :key="idx">
                    <button @click="setSimBg(bg)" 
                            class="px-2.5 py-1 rounded-xl text-[11px] font-semibold transition-all border"
                            :class="currentSimBg === bg.url ? 'bg-amber-500 text-stone-950 border-amber-400 font-bold' : 'bg-white/10 text-stone-300 border-white/10 hover:bg-white/20'">
                        <span x-text="bg.label"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- AR FLOATING HOTSPOT PINS LAYER (Tersebar Rapi, Tidak Menumpuk di Tengah) -->
        <div class="absolute inset-0 z-20 pointer-events-none" x-show="showPins">
            
            <!-- PIN 1: Spot Gelar Tikar & Meja (Bawah / Area Tanah Tempat Tikar Sebenarnya) -->
            <div class="absolute pointer-events-auto cursor-pointer group"
                 style="top: 65%; left: 50%; transform: translate(-50%, -50%);"
                 @click="openPinDetails('tikar')">
                <div class="relative flex flex-col items-center">
                    <div class="ar-pin-pulse w-9 h-9 rounded-full bg-brand-500/90 text-white flex items-center justify-center text-sm shadow-xl border-2 border-white backdrop-blur-sm">
                        <i class="fa-solid fa-rug"></i>
                    </div>
                    <div class="mt-1 px-3 py-1 rounded-full bg-stone-950/85 border border-brand-400 text-[10px] sm:text-[11px] font-bold text-white shadow-lg whitespace-nowrap flex items-center gap-1.5 group-hover:scale-105 transition-transform">
                        <span>📍 Spot Gelar Tikar</span>
                        <i class="fa-solid fa-chevron-right text-[8px] text-brand-400"></i>
                    </div>
                </div>
            </div>

            <!-- PIN 2: Arah Pencahayaan Foto (Sudut Kanan Atas) -->
            <div class="absolute pointer-events-auto cursor-pointer group"
                 style="top: 24%; left: 82%; transform: translate(-50%, -50%);"
                 @click="openPinDetails('cahaya')">
                <div class="relative flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full bg-amber-500/90 text-stone-950 flex items-center justify-center text-xs shadow-xl border-2 border-white">
                        <i class="fa-solid fa-sun"></i>
                    </div>
                    <div class="mt-1 px-2.5 py-0.5 rounded-full bg-stone-950/85 border border-amber-400 text-[10px] font-bold text-amber-300 shadow-lg whitespace-nowrap">
                        ☀️ Cahaya 45°
                    </div>
                </div>
            </div>

            <!-- PIN 3: Area Teduh / Sejuk (Sudut Kiri Atas) -->
            <div class="absolute pointer-events-auto cursor-pointer group"
                 style="top: 26%; left: 16%; transform: translate(-50%, -50%);"
                 @click="openPinDetails('teduh')">
                <div class="relative flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full bg-emerald-600/90 text-white flex items-center justify-center text-xs shadow-xl border-2 border-white">
                        <i class="fa-solid fa-tree"></i>
                    </div>
                    <div class="mt-1 px-2.5 py-0.5 rounded-full bg-stone-950/85 border border-emerald-400 text-[10px] font-bold text-emerald-300 shadow-lg whitespace-nowrap">
                        🌳 Zona Sejuk
                    </div>
                </div>
            </div>

            <!-- PIN 4: Sudut Foto Estetik Instagram (Sudut Kanan Bawah) -->
            <div class="absolute pointer-events-auto cursor-pointer group"
                 style="top: 72%; left: 82%; transform: translate(-50%, -50%);"
                 @click="openPinDetails('angle')">
                <div class="relative flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full bg-purple-600/90 text-white flex items-center justify-center text-xs shadow-xl border-2 border-white">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <div class="mt-1 px-2.5 py-0.5 rounded-full bg-stone-950/85 border border-purple-400 text-[10px] font-bold text-purple-200 shadow-lg whitespace-nowrap">
                        📸 Best Angle
                    </div>
                </div>
            </div>

        </div>

        <!-- PLACED VIRTUAL PROPS CANVAS LAYER -->
        <div class="absolute inset-0 z-20 pointer-events-auto overflow-hidden" id="propsContainer">
            <template x-for="(prop, index) in placedProps" :key="prop.id">
                <div class="absolute virtual-prop group"
                     :style="`left: ${prop.x}px; top: ${prop.y}px; transform: scale(${prop.scale}) rotate(${prop.rotation}deg);`"
                     @mousedown="startDrag($event, index)"
                     @touchstart.passive="startTouchDrag($event, index)">
                    
                    <!-- Prop Card Container -->
                    <div class="relative flex flex-col items-center">
                        
                        <!-- Floating Controls for Selected Prop -->
                        <div x-show="selectedPropIndex === index" 
                             class="mb-2 flex items-center gap-1.5 bg-stone-900/95 border border-white/20 p-1.5 rounded-2xl shadow-2xl z-30 backdrop-blur-md">
                            <!-- Scale Up -->
                            <button @click.stop="resizeProp(index, 0.15)" class="w-7 h-7 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center" title="Perbesar">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                            <!-- Scale Down -->
                            <button @click.stop="resizeProp(index, -0.15)" class="w-7 h-7 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center" title="Perkecil">
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>
                            <!-- Rotate -->
                            <button @click.stop="rotateProp(index, 30)" class="w-7 h-7 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center" title="Putar">
                                <i class="fa-solid fa-rotate-right text-xs"></i>
                            </button>
                            <!-- Delete -->
                            <button @click.stop="removeProp(index)" class="w-7 h-7 rounded-xl bg-rose-500/80 hover:bg-rose-600 text-white text-xs flex items-center justify-center" title="Hapus">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>

                        <!-- Prop Image in Clean Rounded Pod -->
                        <div class="w-32 h-32 sm:w-36 sm:h-36 rounded-3xl overflow-hidden bg-white/95 p-2 shadow-2xl border-2 transition-all cursor-grab active:cursor-grabbing"
                             :class="selectedPropIndex === index ? 'border-brand-500 ring-4 ring-brand-400/40' : 'border-white/80'">
                            <img :src="prop.image" :alt="prop.name" 
                                 class="w-full h-full object-contain pointer-events-none">
                        </div>

                        <!-- Label under prop -->
                        <p class="text-[10px] text-center font-bold text-white bg-black/75 px-3 py-0.5 rounded-full mt-1.5 border border-white/20 shadow-md backdrop-blur-xs whitespace-nowrap" x-text="prop.name"></p>
                    </div>
                </div>
            </template>
        </div>

        <!-- BOTTOM CONTROL BAR & DRAWER -->
        <div class="relative z-30 bg-gradient-to-t from-stone-950 via-stone-950/90 to-transparent pt-6 pb-6 px-4 sm:px-6">
            
            <!-- Quick Actions: Shutter Snapshot, Clear Props, View Recommendation -->
            <div class="flex items-center justify-between max-w-xl mx-auto">
                
                <!-- Open Detailed Analysis Sheet -->
                <button @click="showAnalysisSheet = true" 
                        class="px-4 py-2.5 rounded-2xl bg-white/15 hover:bg-white/25 border border-white/20 text-xs font-bold text-white flex items-center gap-2 backdrop-blur-md transition-all shadow-lg">
                    <i class="fa-solid fa-chart-pie text-brand-400"></i>
                    <span>Analisis Spot</span>
                </button>

                <!-- Center Shutter Button: Take AR Photo -->
                <button @click="takeArSnapshot()" 
                        class="relative group w-16 h-16 rounded-full bg-white/20 p-1 flex items-center justify-center border-2 border-white backdrop-blur-md hover:scale-105 active:scale-95 transition-all shadow-2xl"
                        title="Ambil Foto AR">
                    <div class="w-13 h-13 rounded-full bg-brand-500 group-hover:bg-brand-600 text-white flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                </button>

                <!-- Clear Props or Recommendation CTA -->
                <div class="flex items-center gap-2">
                    <button x-show="placedProps.length > 0" 
                            @click="placedProps = []" 
                            class="px-3 py-2.5 rounded-2xl bg-rose-500/20 hover:bg-rose-500/40 border border-rose-500/40 text-xs font-bold text-rose-300 flex items-center gap-1.5 transition-all"
                            title="Reset Semua Alat Virtual">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span class="hidden sm:inline">Reset</span>
                    </button>
                    <button @click="showPropsDrawer = !showPropsDrawer" 
                            class="px-4 py-2.5 rounded-2xl border text-xs font-bold flex items-center gap-2 backdrop-blur-md transition-all shadow-lg"
                            :class="showPropsDrawer ? 'bg-brand-500 border-brand-400 text-white' : 'bg-white/15 border-white/20 text-white hover:bg-white/25'">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <span>+ Alat Piknik</span>
                    </button>
                </div>

            </div>

            <!-- VIRTUAL PROPS SELECTOR CAROUSEL (BOTTOM DRAWER) -->
            <div x-show="showPropsDrawer" x-transition 
                 class="max-w-4xl mx-auto mt-2 p-3 bg-stone-900/95 border border-white/15 rounded-3xl backdrop-blur-xl shadow-2xl">
                <div class="flex items-center justify-between mb-2 px-1">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-wand-magic-sparkles text-brand-400 text-xs"></i>
                        <span class="text-xs font-bold text-stone-200">Pilih Alat Pikniverse untuk Dicoba di Spot Ini:</span>
                    </div>
                    <span class="text-[10px] text-stone-400">Sentuh untuk memunculkan ke layar AR</span>
                </div>

                <!-- Horizontal scrollable props list -->
                <div class="flex items-center gap-3 overflow-x-auto pb-1 scrollbar-thin">
                    @foreach($arItems as $item)
                        <button type="button" 
                                @click="addPropToScene('{{ $item->name }}', '{{ asset($item->image_url) }}', '{{ $item->slug }}', {{ $item->rent_price_per_day }})"
                                class="shrink-0 flex flex-col items-center p-2 rounded-2xl bg-stone-800/80 hover:bg-brand-500/20 border border-white/10 hover:border-brand-500 transition-all text-center w-24 group">
                            <div class="w-14 h-14 rounded-full overflow-hidden bg-stone-700/50 p-1 mb-1 border border-white/20 group-hover:scale-105 transition-transform">
                                <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" class="w-full h-full object-cover rounded-full">
                            </div>
                            <span class="text-[10px] font-bold text-stone-200 line-clamp-1 group-hover:text-brand-300">{{ $item->name }}</span>
                            <span class="text-[9px] text-brand-400 font-semibold mt-0.5">Rp {{ number_format($item->rent_price_per_day, 0, ',', '.') }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

    <!-- 1. POPUP: PIN DETAIL MODAL (STRATEGI PENATAAN AREA) -->
    <div x-show="activePinModal" 
         x-cloak 
         x-transition.opacity 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div @click.away="activePinModal = null" 
             class="bg-stone-900 border border-white/20 rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl relative text-left animate-scale-up">
            
            <button @click="activePinModal = null" class="absolute top-4 right-4 p-2 text-stone-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <!-- Modal Content Based on Selected Pin -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl font-bold"
                     :class="pinInfo.badgeClass">
                    <i :class="pinInfo.icon"></i>
                </div>
                <div>
                    <h3 class="font-serif text-lg font-bold text-white" x-text="pinInfo.title"></h3>
                    <p class="text-xs text-brand-400 font-semibold" x-text="pinInfo.subtitle"></p>
                </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-stone-800/80 border border-white/10 text-xs text-stone-300 leading-relaxed" x-text="pinInfo.description">
            </div>

            <!-- Recommended Gear for this pin -->
            <div class="pt-2 border-t border-white/10">
                <p class="text-[11px] font-bold text-stone-400 uppercase tracking-wider mb-2">Perlengkapan Pikniverse yang Cocok di Sini:</p>
                <div class="flex items-center justify-between p-3 rounded-xl bg-stone-800 border border-brand-500/30">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-sparkles text-amber-400"></i>
                        <div>
                            <p class="font-bold text-xs text-white" x-text="pinInfo.gearName"></p>
                            <p class="text-[10px] text-stone-400" x-text="pinInfo.gearPrice"></p>
                        </div>
                    </div>
                    <a :href="pinInfo.gearLink" 
                       class="px-3 py-1.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs transition-colors">
                        Lihat Alat
                    </a>
                </div>
            </div>

            <button @click="activePinModal = null" 
                    class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-colors">
                Tutup Panduan
            </button>
        </div>
    </div>

    <!-- 2. POPUP: DETAILED SPOT ANALYSIS & PACKAGE RECOMMENDATION DRAWER -->
    <div x-show="showAnalysisSheet" 
         x-cloak 
         x-transition.opacity 
         class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/75 backdrop-blur-sm">
        <div @click.away="showAnalysisSheet = false" 
             class="bg-stone-900 border-t sm:border border-white/20 rounded-t-3xl sm:rounded-3xl max-w-xl w-full p-6 max-h-[85vh] overflow-y-auto space-y-6 shadow-2xl relative text-left">
            
            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center text-2xl font-bold">
                        <i class="fa-solid fa-radar"></i>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl font-bold text-white">Laporan Analisis Spot AI</h3>
                        <p class="text-xs text-stone-400">Hasil pembacaan sensor kamera & kecocokan tata letak piknik</p>
                    </div>
                </div>
                <button @click="showAnalysisSheet = false" class="p-2 text-stone-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Score Progress Bars -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl bg-stone-800/80 border border-white/10">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-stone-400">Pencahayaan (Lux)</span>
                        <span class="font-bold text-amber-400" x-text="`${lightingScore}%`">95%</span>
                    </div>
                    <div class="w-full bg-stone-700 h-2 rounded-full overflow-hidden">
                        <div class="bg-amber-400 h-full rounded-full transition-all duration-500" :style="`width: ${lightingScore}%`"></div>
                    </div>
                    <p class="text-[10px] text-stone-400 mt-1.5" x-text="lightingAdvice">Sinar alami seimbang, bebas silau tajam.</p>
                </div>

                <div class="p-3.5 rounded-2xl bg-stone-800/80 border border-white/10">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-stone-400">Kerataan Permukaan</span>
                        <span class="font-bold text-emerald-400" x-text="`${flatnessScore}%`">94%</span>
                    </div>
                    <div class="w-full bg-stone-700 h-2 rounded-full overflow-hidden">
                        <div class="bg-emerald-400 h-full rounded-full transition-all duration-500" :style="`width: ${flatnessScore}%`"></div>
                    </div>
                    <p class="text-[10px] text-stone-400 mt-1.5">Stabil & aman untuk rak saji & meja lipat.</p>
                </div>
            </div>

            <!-- Strategy Suggestions Breakdown -->
            <div class="space-y-2.5 text-xs">
                <h4 class="font-bold text-stone-300 uppercase tracking-wider text-[11px]">Rekomendasi Tata Letak:</h4>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-stone-800/50 border border-white/5">
                    <i class="fa-solid fa-check-circle text-emerald-400 text-sm mt-0.5"></i>
                    <div>
                        <strong class="text-white block">Posisi Tikar Utama</strong>
                        <span class="text-stone-400">Gelar Tikar Tartan di tengah area dengan sudut menghadap sumber cahaya alami agar hasil foto cerah merata.</span>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-3 rounded-xl bg-stone-800/50 border border-white/5">
                    <i class="fa-solid fa-check-circle text-emerald-400 text-sm mt-0.5"></i>
                    <div>
                        <strong class="text-white block">Perlindungan Makanan & Minuman</strong>
                        <span class="text-stone-400">Letakkan Keranjang Buah & Snack di sisi kiri (area teduh) agar makanan tidak terkena terik matahari langsung.</span>
                    </div>
                </div>
            </div>

            <!-- Recommended Package Card -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-brand-900/60 to-stone-800 border border-brand-500/40">
                <span class="text-[10px] font-bold uppercase tracking-wider text-brand-300 bg-brand-500/20 px-2.5 py-0.5 rounded-full border border-brand-500/30">
                    Paket Paling Sesuai untuk Spot Ini
                </span>
                <div class="flex items-center justify-between mt-3">
                    <div>
                        <h4 class="font-serif text-lg font-bold text-white">Paket C (Meja Kayu + Cermin Vintage)</h4>
                        <p class="text-xs text-stone-300 mt-0.5">Komplit dengan Tikar, Keranjang Jumbo, 2 Gelas Wine, & Rak Saji.</p>
                        <p class="text-sm font-black text-brand-400 mt-1">Hanya Rp 55.000 <span class="text-xs font-normal text-stone-400">/ hari</span></p>
                    </div>
                    <a href="{{ route('packages.show', 'paket-c') }}" 
                       class="px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-lg shadow-brand-500/30 transition-all shrink-0">
                        Sewa Paket
                    </a>
                </div>
            </div>

            <!-- Direct WhatsApp Consultation Button -->
            <a :href="`https://wa.me/{{ $whatsappNumber }}?text=${encodeURIComponent(getWhatsAppMessage())}`" 
               target="_blank"
               class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span>Konsultasikan Spot Ini ke Admin Pikniverse</span>
            </a>

        </div>
    </div>

    <!-- 3. POPUP: SNAPSHOT RESULT PREVIEW MODAL -->
    <div x-show="snapshotImage" 
         x-cloak 
         x-transition.opacity 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
        <div @click.away="snapshotImage = null" 
             class="bg-stone-900 border border-white/20 rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl relative text-left animate-scale-up">
            
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-camera-retro text-brand-400"></i>
                    <h3 class="font-serif text-lg font-bold text-white">Hasil Foto AR Spot Piknik</h3>
                </div>
                <button @click="snapshotImage = null" class="p-2 text-stone-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Image Preview with AR Watermark -->
            <div class="rounded-2xl overflow-hidden border border-white/20 shadow-xl bg-black max-h-[50vh] flex items-center justify-center">
                <img :src="snapshotImage" alt="Snapshot AR Spot Piknik" class="w-full h-auto object-contain">
            </div>

            <!-- Actions: Download & Share to WhatsApp -->
            <div class="grid grid-cols-2 gap-3 pt-2">
                <a :href="snapshotImage" download="Pikniverse-AR-Spot.jpg" 
                   class="py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-download"></i> Unduh Foto
                </a>
                <a :href="`https://wa.me/{{ $whatsappNumber }}?text=${encodeURIComponent(getWhatsAppMessage())}`" 
                   target="_blank"
                   class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors shadow-lg shadow-emerald-600/30">
                    <i class="fa-brands fa-whatsapp text-sm"></i> Kirim ke Admin
                </a>
            </div>

        </div>
    </div>

    <!-- 4. POPUP: PANDUAN PENGGUNAAN FITUR AR -->
    <div x-show="showHelpModal" 
         x-cloak 
         x-transition.opacity 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.away="showHelpModal = false" 
             class="bg-stone-900 border border-white/20 rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl relative text-left animate-scale-up">
            
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb text-amber-400"></i> Cara Pakai AR Spot Finder
                </h3>
                <button @click="showHelpModal = false" class="p-2 text-stone-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <ol class="space-y-3 text-xs text-stone-300">
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-brand-500 text-white font-bold text-[10px] flex items-center justify-center shrink-0">1</span>
                    <span><strong>Arahkan Kamera ke Spot:</strong> Berdiri menghadap area taman/rumput yang ingin Anda gunakan untuk piknik.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-brand-500 text-white font-bold text-[10px] flex items-center justify-center shrink-0">2</span>
                    <span><strong>Pantau Analisis Pintar:</strong> Sistem otomatis membaca sensor pencahayaan, arah matahari, serta tingkat kerataan tanah.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-brand-500 text-white font-bold text-[10px] flex items-center justify-center shrink-0">3</span>
                    <span><strong>Klik Pin Panduan (📍, ☀️, 🌳):</strong> Dapatkan tips strategis penataan posisi tikar, meja, dan sudut foto terbaik.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-brand-500 text-white font-bold text-[10px] flex items-center justify-center shrink-0">4</span>
                    <span><strong>Coba Pasang Alat (+ Alat Piknik):</strong> Tarik & sesuaikan ukuran perlengkapan sewa virtual langsung di atas layar Anda!</span>
                </li>
            </ol>

            <button @click="showHelpModal = false" 
                    class="w-full py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs transition-colors">
                Mengerti & Mulai Scan
            </button>
        </div>
    </div>

</div>

<!-- JAVASCRIPT: AR ENGINE & SENSORS SCRIPT -->
<script>
function arScanner() {
    return {
        // State variables
        isScanning: true,
        isSimulation: false,
        showPins: true,
        showPropsDrawer: false,
        showAnalysisSheet: false,
        showHelpModal: false,
        activePinModal: null,
        snapshotImage: null,
        cameraReady: false,
        cameraError: null,

        // Telemetry Data (Real-time Dynamic Feedback)
        spotScore: 45,
        spotStatusTitle: 'Menganalisis Spot...',
        spotNotificationMessage: 'Arahkan kamera ke area sekitar untuk membaca kelayakan spot...',
        spotRatingLabel: 'Memindai...',
        lightingScore: 50,
        lightingStatusText: 'Membaca Cahaya...',
        lightingColorClass: 'text-stone-300',
        lightingIcon: '☀️',
        lightingAdvice: 'Arahkan kamera ke area dengan pencahayaan alami.',
        surfaceStatusText: 'Datar (1.0°)',
        flatnessScore: 90,
        currentTilt: 1.0,
        simBrightness: 100,

        // Hardware & MediaStream
        videoStream: null,
        facingMode: 'environment', // Rear camera by default
        hasMultipleCameras: false,

        // Placed AR Props
        placedProps: [],
        selectedPropIndex: null,
        draggingIndex: null,
        dragOffsetX: 0,
        dragOffsetY: 0,

        // Preset Simulation Backgrounds (Termasuk Spot Bagus & Spot Buruk)
        currentSimBg: '{{ asset("images/hero-picnic-setup.jpg") }}',
        simulationBgs: [
            {
                label: '🌿 Area Pikniverse',
                url: '{{ asset("images/hero-picnic-setup.jpg") }}',
                score: 96,
                statusTitle: 'Spot Sangat Bagus!',
                ratingLabel: 'Sangat Direkomendasikan 🌿',
                lighting: 'Optimal (Rindang & Lembut)',
                surface: 'Datar (0.5°)',
                msg: 'Pencahayaan alami sangat seimbang, teduh & rumput hijau datar. Ideal untuk menggelar Tikar & Paket Pikniverse!'
            },
            {
                label: '🌅 Tepi Danau',
                url: 'https://images.unsplash.com/photo-1511497584788-87676104235f?auto=format&fit=crop&w=1600&q=80',
                score: 92,
                statusTitle: 'Spot Sangat Bagus!',
                ratingLabel: 'Sangat Direkomendasikan 🌿',
                lighting: 'Golden Hour Indah',
                surface: 'Stabil (1.2°)',
                msg: 'Sinar golden hour hangat & pemandangan terbuka danau yang menawan untuk foto estetis.'
            },
            {
                label: '🏕️ Padang Rumput',
                url: 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=1600&q=80',
                score: 75,
                statusTitle: 'Spot Cukup Baik',
                ratingLabel: 'Spot Cukup Baik ⚠️',
                lighting: 'Terik Matahari',
                surface: 'Sedikit Miring (3.2°)',
                msg: 'Area luas namun matahari terik. Disarankan memakai Tenda Teepee atau Payung Bening Pikniverse.'
            },
            {
                label: '🧱 Dinding Ruangan (Spot Buruk)',
                url: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1600&q=80',
                score: 35,
                statusTitle: 'Spot Kurang Cocok',
                ratingLabel: 'Kurang Cocok ❌',
                lighting: 'Lampu Redup (Indoor)',
                surface: 'Tegak / Dinding (85°)',
                msg: 'Terdeteksi dinding ruangan tertutup & lampu redup. Tidak cocok untuk piknik outdoor!'
            }
        ],

        // Pin Modal Content dictionary
        pinInfo: {},

        // Initialize Camera and Sensor loops
        init() {
            this.startCamera();
            this.initDeviceSensors();
            this.startAnalysisLoop();

            // Mulai dengan layar bersih (tanpa objek menumpuk di tengah)
            this.placedProps = [];

            // Global mouse/touch events for drag & drop
            window.addEventListener('mousemove', (e) => this.onDrag(e));
            window.addEventListener('mouseup', () => this.stopDrag());
            window.addEventListener('touchmove', (e) => this.onTouchDrag(e), { passive: false });
            window.addEventListener('touchend', () => this.stopDrag());
        },

        // Request camera access
        async startCamera() {
            this.cameraError = null;
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                console.warn('getUserMedia not supported, falling back to Simulation mode.');
                this.isSimulation = true;
                this.cameraReady = false;
                return;
            }

            try {
                // Check available devices
                const devices = await navigator.mediaDevices.enumerateDevices();
                const videoDevices = devices.filter(d => d.kind === 'videoinput');
                this.hasMultipleCameras = videoDevices.length > 1;

                if (videoDevices.length === 0) {
                    console.warn('No camera hardware found.');
                    this.isSimulation = true;
                    this.cameraReady = false;
                    this.cameraError = 'Kamera tidak terdeteksi pada perangkat ini.';
                    return;
                }

                if (this.videoStream) {
                    this.videoStream.getTracks().forEach(track => track.stop());
                }

                const constraints = {
                    video: {
                        facingMode: { ideal: this.facingMode },
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    },
                    audio: false
                };

                const stream = await navigator.mediaDevices.getUserMedia(constraints);
                this.videoStream = stream;
                const videoEl = document.getElementById('arVideo');
                if (videoEl) {
                    videoEl.muted = true;
                    videoEl.playsInline = true;
                    videoEl.srcObject = stream;
                    videoEl.onloadedmetadata = () => {
                        videoEl.play().then(() => {
                            this.cameraReady = true;
                            this.isSimulation = false;
                        }).catch(e => {
                            console.warn('Autoplay prevented:', e);
                            this.cameraReady = true;
                            this.isSimulation = false;
                        });
                    };
                }
            } catch (err) {
                console.warn('Camera permission denied or camera not found:', err);
                this.isSimulation = true; // Seamless fallback
                this.cameraReady = false;
                this.cameraError = 'Izin kamera belum diaktifkan.';
            }
        },

        // Switch front/back camera
        switchCamera() {
            this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
            this.startCamera();
        },

        // Toggle Simulation vs Live Camera
        toggleSimulationMode() {
            this.isSimulation = !this.isSimulation;
            if (!this.isSimulation) {
                this.startCamera();
            } else {
                if (this.videoStream) {
                    this.videoStream.getTracks().forEach(track => track.stop());
                }
                this.cameraReady = false;
            }
        },

        // Set simulation background
        setSimBg(bg) {
            this.currentSimBg = bg.url;
            this.spotScore = bg.score;
            this.spotStatusTitle = bg.statusTitle || 'Spot Simulasi';
            this.spotRatingLabel = bg.ratingLabel || 'Simulasi';
            this.lightingStatusText = bg.lighting;
            this.surfaceStatusText = bg.surface;
            this.spotNotificationMessage = bg.msg || 'Simulasi area piknik aktif.';
        },

        // Continuous Frame Luminosity & Color Temperature Analysis Loop (Real-Time AI Vision)
        startAnalysisLoop() {
            const canvas = document.getElementById('analysisCanvas');
            const video = document.getElementById('arVideo');
            if (!canvas) return;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });

            setInterval(() => {
                if (!this.isScanning) return;

                if (!this.isSimulation && video && video.readyState === video.HAVE_ENOUGH_DATA) {
                    canvas.width = 64;
                    canvas.height = 48;
                    ctx.drawImage(video, 0, 0, 64, 48);

                    const frameData = ctx.getImageData(0, 0, 64, 48).data;
                    const totalPixels = frameData.length / 4;

                    let totalLum = 0;
                    let greenCount = 0;
                    let skinCount = 0;
                    let indoorCount = 0;
                    let overexposedCount = 0;
                    let underexposedCount = 0;

                    for (let i = 0; i < frameData.length; i += 4) {
                        const r = frameData[i];
                        const g = frameData[i + 1];
                        const b = frameData[i + 2];

                        // Perceived Luminance (ITU-R BT.709)
                        const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                        totalLum += lum;

                        if (lum > 225) overexposedCount++;
                        if (lum < 35) underexposedCount++;

                        // 1. Deteksi Kulit / Wajah Manusia (Human Skin Tone)
                        // Aturan RGB standar deteksi warna kulit wajah:
                        // R dominan > G dan B, dengan r > 80, g > 35, b > 20, dan selisih R-G dan R-B khas pigmen kulit
                        const isSkin = (r > 80 && g > 35 && b > 20 && 
                                        r > g && r > b && 
                                        (r - g) >= 10 && (r - b) >= 14 && 
                                        (Math.max(r, g, b) - Math.min(r, g, b)) >= 15);

                        if (isSkin) {
                            skinCount++;
                        }
                        // 2. Deteksi Rumput Alami Hijau Asli (True Green Grass/Leaves)
                        // Rumput murni memiliki channel Green lebih dominan daripada Red dan Blue
                        else if (g > 50 && g > r * 1.15 && g > b * 1.15) {
                            greenCount++;
                        }
                        // 3. Deteksi Dinding/Plafon/Lantai Keramik Polos Ruangan (Neutral indoor surface)
                        else {
                            const max = Math.max(r, g, b);
                            const min = Math.min(r, g, b);
                            const sat = max > 0 ? (max - min) / max : 0;
                            if (sat < 0.22 && lum > 35 && lum < 225) {
                                indoorCount++;
                            }
                        }
                    }

                    const avgLum = totalLum / totalPixels;
                    const greenRatio = greenCount / totalPixels;
                    const skinRatio = skinCount / totalPixels;
                    const indoorRatio = indoorCount / totalPixels;
                    const overexposedRatio = overexposedCount / totalPixels;
                    const underexposedRatio = underexposedCount / totalPixels;

                    this.processRealTimeTelemetry(avgLum, greenRatio, indoorRatio, skinRatio, overexposedRatio, underexposedRatio);

                } else if (this.isSimulation) {
                    // In simulation mode, keep gentle live variance
                    const noise = (Math.random() * 2 - 1);
                    this.simulatedStep(noise);
                }
            }, 300); // 3.3 FPS for real-time responsiveness as camera moves
        },

        // Real-time AI processing of camera frames
        processRealTimeTelemetry(avgLum, greenRatio, indoorRatio, skinRatio, overexposedRatio, underexposedRatio) {
            // 1. Lighting Analysis (0 - 100%)
            let lScore = 0;
            let lText = '';
            let lClass = '';
            let lIcon = '☀️';
            let lAdvice = '';

            if (avgLum < 50) {
                lScore = Math.max(15, Math.round((avgLum / 50) * 45));
                lText = 'Gelap / Kurang Cahaya';
                lClass = 'text-rose-400';
                lIcon = '🌙';
                lAdvice = 'Area terlalu gelap. Geser ke tempat yang terkena cahaya alami.';
            } else if (avgLum < 90) {
                lScore = Math.round(45 + ((avgLum - 50) / 40) * 25);
                lText = 'Agak Redup (Cahaya Rendah)';
                lClass = 'text-amber-400';
                lIcon = '⛅';
                lAdvice = 'Pencahayaan agak remang. Hasil foto piknik mungkin berbutir (noise).';
            } else if (avgLum > 210 || overexposedRatio > 0.35) {
                lScore = Math.max(25, Math.round(75 - overexposedRatio * 50));
                lText = 'Silau / Terik Ekstrem';
                lClass = 'text-rose-400';
                lIcon = '☀️';
                lAdvice = 'Silau matahari langsung! Disarankan menggunakan Tenda Pikniverse.';
            } else {
                // Optimal natural lighting (90 - 210)
                lScore = Math.min(99, Math.round(85 + (1 - Math.abs(avgLum - 145) / 60) * 14));
                lText = 'Optimal (Cahaya Alami)';
                lClass = 'text-emerald-400';
                lIcon = '☀️';
                lAdvice = 'Pencahayaan alami sangat seimbang, bebas silau tajam.';
            }
            this.lightingScore = lScore;
            this.lightingStatusText = lText;
            this.lightingColorClass = lClass;
            this.lightingIcon = lIcon;
            this.lightingAdvice = lAdvice;

            // 2. Human Face / Person Detection (Prioritas Utama agar tidak salah mendeteksi wajah sebagai rumput)
            const isPersonFace = (skinRatio > 0.12);

            // 3. Nature & Environment Analysis (0 - 100%)
            let nScore = 0;
            let envReason = '';

            if (isPersonFace) {
                // Kamera mengarah ke wajah atau tubuh manusia
                nScore = 15;
                envReason = 'Terdeteksi wajah atau orang di depan kamera (bukan area tanah untuk piknik).';
            } else if (greenRatio > 0.22) {
                // Area rumput hijau alami outdoor asli
                nScore = Math.min(100, Math.round(65 + greenRatio * 85));
                envReason = 'Terdeteksi rumput alami & area terbuka hijau.';
            } else if (indoorRatio > 0.35 && greenRatio < 0.10) {
                // Dinding / plafon / kamar indoor
                nScore = 20;
                envReason = 'Terdeteksi dinding / ruangan tertutup (bukan area piknik outdoor).';
            } else if (greenRatio > 0.08) {
                // Sebagian rumput / pinggir taman
                nScore = Math.round(45 + greenRatio * 50);
                envReason = 'Area outdoor campuran (perlu arahkan ke rumput yang lebih luas).';
            } else {
                nScore = 30;
                envReason = 'Lantai keras / bukan permukaan rumput piknik.';
            }

            // 4. Surface Tilt Factor (Kemiringan Perangkat)
            let tScore = 95;
            if (this.currentTilt > 25) {
                tScore = Math.max(20, Math.round(95 - (this.currentTilt - 20) * 2.5));
            }

            // 5. Combined Spot Score Calculation
            let targetScore;
            if (isPersonFace) {
                // Jika terdeteksi wajah/orang, kunci skor di 25-32% (Kurang Cocok)
                targetScore = Math.min(32, Math.round(15 + (1 - Math.min(1, skinRatio)) * 15));
            } else if (indoorRatio > 0.35 && greenRatio < 0.10) {
                // Jika dinding ruangan tertutup, skor maksimal 38%
                targetScore = Math.min(38, Math.round((lScore * 0.30) + (nScore * 0.50) + (tScore * 0.20)));
            } else {
                targetScore = Math.round((lScore * 0.40) + (nScore * 0.40) + (tScore * 0.20));
            }

            // Smooth moving average for fluid live response
            this.spotScore = Math.round(this.spotScore * 0.5 + targetScore * 0.5);

            // 6. Dynamic Notification Messages based on Spot Score & Environment
            if (isPersonFace) {
                this.spotRatingLabel = 'Kurang Cocok ❌';
                this.spotStatusTitle = 'Terdeteksi Wajah / Orang 👤';
                this.spotNotificationMessage = 'Kamera mengarah ke wajah atau orang di depan Anda. Arahkan kamera ke bawah menuju permukaan rumput taman untuk mencari spot piknik!';
            } else if (this.spotScore < 60) {
                this.spotRatingLabel = 'Kurang Cocok ❌';
                this.spotStatusTitle = (indoorRatio > 0.35) ? 'Spot Ruangan Tertutup 🧱' : 'Spot Kurang Cocok';

                if (avgLum < 75) {
                    this.spotNotificationMessage = 'Pencahayaan terlalu gelap & ' + envReason + ' Arahkan kamera ke taman luar ruangan.';
                } else if (indoorRatio > 0.35) {
                    this.spotNotificationMessage = envReason + ' Cari area taman / rumput terbuka untuk piknik.';
                } else if (this.currentTilt > 25) {
                    this.spotNotificationMessage = 'Kamera mengarah terlalu tegak (dinding). Arahkan kamera ke bawah menuju permukaan tanah/rumput.';
                } else {
                    this.spotNotificationMessage = 'Area ini belum memenuhi standar kelayakan piknik (Skor: ' + this.spotScore + '%).';
                }
            } else if (this.spotScore < 80) {
                this.spotRatingLabel = 'Spot Cukup Baik ⚠️';
                this.spotStatusTitle = 'Spot Cukup Baik';
                this.spotNotificationMessage = 'Bisa digunakan, namun ' + (greenRatio < 0.25 ? 'area rumput masih minim' : 'pencahayaan belum maksimal') + '. Geser sedikit untuk spot 90%+.';
            } else {
                this.spotRatingLabel = 'Sangat Direkomendasikan 🌿';
                this.spotStatusTitle = 'Spot Sangat Bagus!';
                this.spotNotificationMessage = 'Pencahayaan alami merata & rumput ideal! Sangat direkomendasikan untuk gelar Tikar & Paket Pikniverse.';
            }
        },

        simulatedStep(noise) {
            // In simulation mode, keep score gentle around currentSimBg preset
            const activeBg = this.simulationBgs.find(b => b.url === this.currentSimBg);
            if (activeBg) {
                this.spotScore = Math.round(activeBg.score + noise);
                this.spotStatusTitle = activeBg.statusTitle;
                this.spotRatingLabel = activeBg.ratingLabel;
                this.lightingStatusText = activeBg.lighting;
                this.surfaceStatusText = activeBg.surface;
                this.spotNotificationMessage = activeBg.msg;
            }
        },

        // Device Orientation Level Sensor
        initDeviceSensors() {
            if (window.DeviceOrientationEvent && typeof window.DeviceOrientationEvent.requestPermission === 'function') {
                // iOS 13+ permission request
                window.addEventListener('click', () => {
                    DeviceOrientationEvent.requestPermission().then(res => {
                        if (res === 'granted') {
                            window.addEventListener('deviceorientation', (e) => this.handleOrientation(e));
                        }
                    }).catch(() => {});
                }, { once: true });
            } else if (window.DeviceOrientationEvent) {
                window.addEventListener('deviceorientation', (e) => this.handleOrientation(e));
            }
        },

        handleOrientation(event) {
            if (event.gamma !== null && event.beta !== null) {
                const tilt = Math.abs(event.gamma).toFixed(1);
                this.currentTilt = parseFloat(tilt);
                if (tilt < 4) {
                    this.surfaceStatusText = `Datar & Stabil (${tilt}°)`;
                    this.flatnessScore = 96;
                } else if (tilt < 12) {
                    this.surfaceStatusText = `Sedikit Miring (${tilt}°)`;
                    this.flatnessScore = 82;
                } else {
                    this.surfaceStatusText = `Miring / Curam (${tilt}°)`;
                    this.flatnessScore = 55;
                }
            }
        },

        // Open modal for clicked AR pin
        openPinDetails(pinType) {
            if (pinType === 'tikar') {
                this.pinInfo = {
                    title: 'Spot Utama: Gelar Tikar & Meja',
                    subtitle: 'Titik Paling Datar & Nyaman',
                    badgeClass: 'bg-brand-500/20 text-brand-400 border border-brand-500/40',
                    icon: 'fa-solid fa-rug',
                    description: 'Zona ini memiliki kontur tanah terdatar dan minim akar tajam. Sangat ideal untuk menggelar Tikar Karpet Tartan Pikniverse serta Meja Lipat Kayu lesehan agar makanan dan minuman tidak tumpah.',
                    gearName: 'Tikar / Karpet Tartan + Meja Lipat Kayu',
                    gearPrice: 'Tarif Sewa: Rp 13.000 + Rp 10.000 / hari',
                    gearLink: '{{ route("catalog.show", "tikar-karpet") }}'
                };
            } else if (pinType === 'cahaya') {
                this.pinInfo = {
                    title: 'Arah Pencahayaan Foto 45°',
                    subtitle: 'Golden Hour Angle Bebas Backlight',
                    badgeClass: 'bg-amber-500/20 text-amber-400 border border-amber-500/40',
                    icon: 'fa-solid fa-sun',
                    description: 'Posisi sumber cahaya datang tepat dari sudut 45 derajat. Arahkan pose foto Anda menghadap arah ini agar wajah terlihat cerah alami dengan rona hangat tanpa menyipitkan mata.',
                    gearName: 'Tripod Bluetooth dengan Remote Shutter',
                    gearPrice: 'Tarif Sewa: Rp 15.000 / hari',
                    gearLink: '{{ route("catalog.show", "tripod-bluetooth") }}'
                };
            } else if (pinType === 'teduh') {
                this.pinInfo = {
                    title: 'Zona Sejuk & Rindang',
                    subtitle: 'Tempat Penyimpanan Makanan & Minuman',
                    badgeClass: 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40',
                    icon: 'fa-solid fa-tree',
                    description: 'Area terlindung dari paparan sinar matahari langsung. Tempatkan Keranjang Buah, Keranjang Snack, dan cooler drink di titik ini agar kue dan minuman tetap dingin dan nikmat disantap.',
                    gearName: 'Keranjang Piknik Jumbo Rotan Estetik',
                    gearPrice: 'Tarif Sewa: Rp 10.000 / hari',
                    gearLink: '{{ route("catalog.show", "keranjang-jumbo") }}'
                };
            } else if (pinType === 'angle') {
                this.pinInfo = {
                    title: 'Sudut Foto Estetik (Rule of Thirds)',
                    subtitle: 'Komposisi Fotografi Instagramable',
                    badgeClass: 'bg-purple-500/20 text-purple-400 border border-purple-500/40',
                    icon: 'fa-solid fa-camera',
                    description: 'Dari sudut ini, latar belakang pepohonan dan langit menyatu sempurna. Gunakan sudut pengambilan gambar sejajar mata (eye level) atau agak rendah (low angle) untuk hasil foto dramatis.',
                    gearName: 'Cermin Hati Vintage & Vas Bunga',
                    gearPrice: 'Tarif Sewa: Rp 5.000 / hari',
                    gearLink: '{{ route("catalog.show", "cermin-vintage") }}'
                };
            }
            this.activePinModal = pinType;
        },

        // Add a virtual prop into AR scene
        addPropToScene(name, image, slug, price) {
            const container = document.getElementById('arContainer');
            const rect = container ? container.getBoundingClientRect() : { width: window.innerWidth, height: window.innerHeight };

            // Posisi ditaruh di area tanah / bawah (60% layar) agar tidak menutupi wajah
            const x = (rect.width / 2) - 64 + (Math.random() * 30 - 15);
            const y = (rect.height * 0.60) + (Math.random() * 30 - 15);

            this.placedProps.push({
                id: Date.now() + Math.random(),
                name: name,
                image: image,
                slug: slug,
                price: price,
                x: x,
                y: y,
                scale: 1.0,
                rotation: 0
            });

            this.selectedPropIndex = this.placedProps.length - 1;
        },

        // Resize prop
        resizeProp(index, delta) {
            if (this.placedProps[index]) {
                this.placedProps[index].scale = Math.max(0.4, Math.min(2.5, this.placedProps[index].scale + delta));
            }
        },

        // Rotate prop
        rotateProp(index, deg) {
            if (this.placedProps[index]) {
                this.placedProps[index].rotation = (this.placedProps[index].rotation + deg) % 360;
            }
        },

        // Remove prop
        removeProp(index) {
            this.placedProps.splice(index, 1);
            this.selectedPropIndex = null;
        },

        // Dragging Logic
        startDrag(e, index) {
            this.selectedPropIndex = index;
            this.draggingIndex = index;
            this.dragOffsetX = e.clientX - this.placedProps[index].x;
            this.dragOffsetY = e.clientY - this.placedProps[index].y;
        },

        startTouchDrag(e, index) {
            this.selectedPropIndex = index;
            this.draggingIndex = index;
            if (e.touches && e.touches[0]) {
                this.dragOffsetX = e.touches[0].clientX - this.placedProps[index].x;
                this.dragOffsetY = e.touches[0].clientY - this.placedProps[index].y;
            }
        },

        onDrag(e) {
            if (this.draggingIndex !== null && this.placedProps[this.draggingIndex]) {
                this.placedProps[this.draggingIndex].x = e.clientX - this.dragOffsetX;
                this.placedProps[this.draggingIndex].y = e.clientY - this.dragOffsetY;
            }
        },

        onTouchDrag(e) {
            if (this.draggingIndex !== null && this.placedProps[this.draggingIndex] && e.touches && e.touches[0]) {
                e.preventDefault();
                this.placedProps[this.draggingIndex].x = e.touches[0].clientX - this.dragOffsetX;
                this.placedProps[this.draggingIndex].y = e.touches[0].clientY - this.dragOffsetY;
            }
        },

        stopDrag() {
            this.draggingIndex = null;
        },

        // Take Snapshot: combines background + video + props + AR badges
        takeArSnapshot() {
            const container = document.getElementById('arContainer');
            const video = document.getElementById('arVideo');
            const shotCanvas = document.createElement('canvas');
            const w = container ? container.clientWidth : 1280;
            const h = container ? container.clientHeight : 720;
            shotCanvas.width = w;
            shotCanvas.height = h;
            const ctx = shotCanvas.getContext('2d');

            // 1. Draw Background (Video or Simulation image)
            if (!this.isSimulation && video && video.readyState === video.HAVE_ENOUGH_DATA) {
                // Calculate cover aspect ratio
                const videoRatio = video.videoWidth / video.videoHeight;
                const canvasRatio = w / h;
                let drawW, drawH, drawX, drawY;

                if (canvasRatio > videoRatio) {
                    drawW = w;
                    drawH = w / videoRatio;
                    drawX = 0;
                    drawY = (h - drawH) / 2;
                } else {
                    drawH = h;
                    drawW = h * videoRatio;
                    drawY = 0;
                    drawX = (w - drawW) / 2;
                }
                ctx.drawImage(video, drawX, drawY, drawW, drawH);
            } else {
                // Draw simulation background
                ctx.fillStyle = '#1c1917';
                ctx.fillRect(0, 0, w, h);
                const simImg = new Image();
                simImg.crossOrigin = 'anonymous';
                simImg.src = this.currentSimBg;
            }

            // 2. Draw Watermark & Telemetry Banner
            ctx.fillStyle = 'rgba(12, 10, 9, 0.75)';
            ctx.fillRect(20, 20, 360, 75);
            ctx.strokeStyle = '#c2410c';
            ctx.lineWidth = 2;
            ctx.strokeRect(20, 20, 360, 75);

            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 16px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('PIKNIVERSE - AR SPOT FINDER', 35, 45);

            ctx.fillStyle = '#22c55e';
            ctx.font = '12px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(`Skor Spot: ${this.spotScore}/100 • ${this.lightingStatusText}`, 35, 68);

            ctx.fillStyle = '#fbbf24';
            ctx.font = '10px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('@pikniverse • WA: 0821-9675-9292', 35, 84);

            // 3. Render Placed Virtual Props
            const promises = this.placedProps.map(prop => {
                return new Promise((resolve) => {
                    const img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onload = () => {
                        ctx.save();
                        ctx.translate(prop.x + 72, prop.y + 72);
                        ctx.rotate((prop.rotation * Math.PI) / 180);
                        ctx.scale(prop.scale, prop.scale);
                        ctx.drawImage(img, -72, -72, 144, 144);
                        ctx.restore();
                        resolve();
                    };
                    img.onerror = () => resolve();
                    img.src = prop.image;
                });
            });

            Promise.all(promises).then(() => {
                this.snapshotImage = shotCanvas.toDataURL('image/jpeg', 0.9);
            });
        },

        // Generate WhatsApp Consultation Message
        getWhatsAppMessage() {
            return `Halo Admin Pikniverse, saya sedang mengecek spot piknik menggunakan fitur AR Spot Finder Pikniverse.\n\n` +
                   `📊 Hasil Analisis AR:\n` +
                   `- Skor Spot: ${this.spotScore}/100 (${this.spotRatingLabel})\n` +
                   `- Pencahayaan: ${this.lightingStatusText}\n` +
                   `- Kerataan Tanah: ${this.surfaceStatusText}\n` +
                   `- Alat yang disimulasikan: ${this.placedProps.map(p => p.name).join(', ') || 'Paket C'}\n\n` +
                   `Saya ingin konsultasi ketersediaan sewa untuk spot ini. Terima kasih!`;
        }
    };
}
</script>
@endsection

