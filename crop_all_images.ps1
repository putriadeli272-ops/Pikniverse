Add-Type -AssemblyName System.Drawing

function Crop-Image {
    param(
        [string]$sourcePath,
        [string]$destPath,
        [int]$x,
        [int]$y,
        [int]$width,
        [int]$height
    )
    $src = [System.Drawing.Bitmap]::FromFile($sourcePath)
    $rect = New-Object System.Drawing.Rectangle($x, $y, $width, $height)
    
    # Create target bitmap
    $dest = New-Object System.Drawing.Bitmap($width, $height)
    $g = [System.Drawing.Graphics]::FromImage($dest)
    $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
    
    $destRect = New-Object System.Drawing.Rectangle(0, 0, $width, $height)
    $g.DrawImage($src, $destRect, $rect, [System.Drawing.GraphicsUnit]::Pixel)
    
    $dest.Save($destPath, [System.Drawing.Imaging.ImageFormat]::Jpeg)
    
    $g.Dispose()
    $dest.Dispose()
    $src.Dispose()
    Write-Output "Saved: $destPath"
}

# 1. Sheet 1: pricelist_satuan_1.jpg
$sheet1 = "D:\tugasRPLO\public\images\pricelists\pricelist_satuan_1.jpg"
$colCenters = @(140, 315, 490, 665)
$rowCenters = @(225, 444, 663, 883)
$cropSize = 160
$half = [int]($cropSize / 2)

$sheet1Items = @(
    # Row 1
    @{ Name = "meja-lipat.jpg"; Col = 0; Row = 0 },
    @{ Name = "kursi-lipat.jpg"; Col = 1; Row = 0 },
    @{ Name = "tripod-bluetooth.jpg"; Col = 2; Row = 0 },
    @{ Name = "meja-lipat-kayu.jpg"; Col = 3; Row = 0 },
    # Row 2
    @{ Name = "tikar-karpet.jpg"; Col = 0; Row = 1 },
    @{ Name = "rak-3-susun.jpg"; Col = 1; Row = 1 },
    @{ Name = "cermin-vintage.jpg"; Col = 2; Row = 1 },
    @{ Name = "keranjang-mini.jpg"; Col = 3; Row = 1 },
    # Row 3
    @{ Name = "tatakan-kotak.jpg"; Col = 0; Row = 2 },
    @{ Name = "piring-putih.jpg"; Col = 1; Row = 2 },
    @{ Name = "tatakan-bulat.jpg"; Col = 2; Row = 2 },
    @{ Name = "keranjang-jumbo.jpg"; Col = 3; Row = 2 },
    # Row 4
    @{ Name = "gelas-wine.jpg"; Col = 0; Row = 3 },
    @{ Name = "keranjang-buah.jpg"; Col = 1; Row = 3 },
    @{ Name = "keranjang-snack.jpg"; Col = 2; Row = 3 },
    @{ Name = "placemat.jpg"; Col = 3; Row = 3 }
)

foreach ($item in $sheet1Items) {
    $x = $colCenters[$item.Col] - $half
    $y = $rowCenters[$item.Row] - $half
    $dest = "D:\tugasRPLO\public\images\products\" + $item.Name
    Crop-Image -sourcePath $sheet1 -destPath $dest -x $x -y $y -width $cropSize -height $cropSize
}

# 2. Sheet 2: pricelist_satuan_2.jpg
$sheet2 = "D:\tugasRPLO\public\images\pricelists\pricelist_satuan_2.jpg"
$sheet2Items = @(
    # Row 1
    @{ Name = "bunga.jpg"; Col = 0; Row = 0 },
    @{ Name = "vas-dan-bunga.jpg"; Col = 1; Row = 0 },
    @{ Name = "taplak-meja-putih.jpg"; Col = 2; Row = 0 },
    @{ Name = "tatakan-ovale.jpg"; Col = 3; Row = 0 },
    # Row 2
    @{ Name = "payung-bening.jpg"; Col = 0; Row = 1 },
    @{ Name = "piring-kayu.jpg"; Col = 1; Row = 1 },
    @{ Name = "topi-pantai.jpg"; Col = 2; Row = 1 },
    @{ Name = "bando.jpg"; Col = 3; Row = 1 },
    # Row 3
    @{ Name = "letter-board.jpg"; Col = 0; Row = 2 },
    @{ Name = "standing-balon.jpg"; Col = 1; Row = 2 },
    @{ Name = "balon-angka.jpg"; Col = 2; Row = 2 },
    @{ Name = "balon.jpg"; Col = 3; Row = 2 },
    # Row 4
    @{ Name = "tenda.jpg"; Col = 0; Row = 3 },
    @{ Name = "banner.jpg"; Col = 1; Row = 3 }
)

foreach ($item in $sheet2Items) {
    $x = $colCenters[$item.Col] - $half
    $y = $rowCenters[$item.Row] - $half
    $dest = "D:\tugasRPLO\public\images\products\" + $item.Name
    Crop-Image -sourcePath $sheet2 -destPath $dest -x $x -y $y -width $cropSize -height $cropSize
}

# 3. Packages from pricelist_paket_a_b_c_d.jpg
$pkgSheet = "D:\tugasRPLO\public\images\pricelists\pricelist_paket_a_b_c_d.jpg"
# Paket A: top-left circular photo (approx x: 50, y: 70, w: 200, h: 200)
Crop-Image -sourcePath $pkgSheet -destPath "D:\tugasRPLO\public\images\packages\paket-a.jpg" -x 55 -y 75 -width 200 -height 200
# Paket B: middle-right circular photo (approx x: 690, y: 190, w: 210, h: 210)
Crop-Image -sourcePath $pkgSheet -destPath "D:\tugasRPLO\public\images\packages\paket-b.jpg" -x 685 -y 190 -width 210 -height 210
# Paket C: middle-left circular photo (approx x: 45, y: 460, w: 215, h: 215)
Crop-Image -sourcePath $pkgSheet -destPath "D:\tugasRPLO\public\images\packages\paket-c.jpg" -x 45 -y 460 -width 215 -height 215
# Paket D: lower-right circular photo (approx x: 680, y: 640, w: 220, h: 220)
Crop-Image -sourcePath $pkgSheet -destPath "D:\tugasRPLO\public\images\packages\paket-d.jpg" -x 680 -y 640 -width 220 -height 220

# 4. Birthday Packages from pricelist_birthday.jpg
$bdaySheet = "D:\tugasRPLO\public\images\pricelists\pricelist_birthday.jpg"
# Let's crop full header or cards for Birthday A, B, C
Crop-Image -sourcePath $bdaySheet -destPath "D:\tugasRPLO\public\images\packages\birthday-a.jpg" -x 30 -y 100 -width 400 -height 330
Crop-Image -sourcePath $bdaySheet -destPath "D:\tugasRPLO\public\images\packages\birthday-b.jpg" -x 460 -y 330 -width 350 -height 330
Crop-Image -sourcePath $bdaySheet -destPath "D:\tugasRPLO\public\images\packages\birthday-c.jpg" -x 30 -y 600 -width 460 -height 380

# 5. Paket Kursi & Meja from pricelist_paket_kursi_meja.jpg
$kursiSheet = "D:\tugasRPLO\public\images\pricelists\pricelist_paket_kursi_meja.jpg"
Crop-Image -sourcePath $kursiSheet -destPath "D:\tugasRPLO\public\images\packages\paket-kursi-meja.jpg" -x 0 -y 350 -width 250 -height 600

Write-Output "ALL IMAGES SUCCESSFULLY CROPPED AND SAVED!"

