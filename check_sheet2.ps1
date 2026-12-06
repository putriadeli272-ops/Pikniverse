Add-Type -AssemblyName System.Drawing
$bmp = [System.Drawing.Bitmap]::FromFile("D:\tugasRPLO\public\images\pricelists\pricelist_satuan_2.jpg")

$colX = 140
$darkY = @()
for ($y = 100; $y -lt 1000; $y++) {
    $c = $bmp.GetPixel($colX, $y)
    if ($c.R -lt 50 -and $c.G -lt 50 -and $c.B -lt 50) {
        $darkY += $y
    }
}
Write-Output "Dark pixels along X=${colX} in sheet 2: $($darkY -join ', ')"
$bmp.Dispose()

