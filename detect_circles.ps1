Add-Type -AssemblyName System.Drawing

$bmp = [System.Drawing.Bitmap]::FromFile("D:\tugasRPLO\public\images\pricelists\pricelist_satuan_1.jpg")

# Let's inspect along horizontal lines and vertical lines to find the black borders of the circles
# Let's test columns: x from 0 to 818, rows: y from 130 to 1000
# Circles are roughly 140-160px diameter.
# Let's test a simple grid estimation and check.
# With 4 columns in 819 px width:
# margins on left and right are roughly 50px each.
# Total width 819 - 100 = 719.
# 4 circles of diameter ~150 with ~35px spacing: 150*4 + 35*3 = 600 + 105 = 705.
# Let's find pixel values along y=200 (Row 1)
$row1Y = 200
$darkPixels = @()
for ($x = 0; $x -lt $bmp.Width; $x++) {
    $c = $bmp.GetPixel($x, $row1Y)
    if ($c.R -lt 50 -and $c.G -lt 50 -and $c.B -lt 50) {
        $darkPixels += $x
    }
}
Write-Output "Dark pixels along Y=${row1Y} : $($darkPixels -join ', ')"
$bmp.Dispose()
