Add-Type -AssemblyName System.Drawing
$bmp = [System.Drawing.Bitmap]::FromFile("D:\tugasRPLO\public\images\pricelists\pricelist_paket_a_b_c_d.jpg")

# Let's inspect along different X and Y coordinates to find circle bounds
# Paket A is at top-left
# Paket B is at middle-right
# Paket C is at lower-left
# Paket D is at lower-right
# Let's sample along Y lines: 170, 310, 530, 750
$lines = @(170, 310, 530, 750)
foreach ($y in $lines) {
    $dark = @()
    for ($x = 0; $x -lt $bmp.Width; $x += 2) {
        $c = $bmp.GetPixel($x, $y)
        if ($c.R -lt 45 -and $c.G -lt 45 -and $c.B -lt 45) {
            $dark += $x
        }
    }
    Write-Output "Y=${y}: $($dark -join ', ')"
}
$bmp.Dispose()

