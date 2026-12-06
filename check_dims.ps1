Add-Type -AssemblyName System.Drawing
$imgs = @(
  'C:\Users\LENOVO\.gemini\antigravity\brain\5f913c85-9df6-42cb-a3a1-de6ebc29694b\.user_uploaded\media_1791858874984_2516ccd2.jpg',
  'C:\Users\LENOVO\.gemini\antigravity\brain\5f913c85-9df6-42cb-a3a1-de6ebc29694b\.user_uploaded\media_1791858874998_a0886851.jpg',
  'C:\Users\LENOVO\.gemini\antigravity\brain\5f913c85-9df6-42cb-a3a1-de6ebc29694b\.user_uploaded\media_1791858875004_e0c8692d.jpg',
  'C:\Users\LENOVO\.gemini\antigravity\brain\5f913c85-9df6-42cb-a3a1-de6ebc29694b\.user_uploaded\media_1791859201744_3b62aed2.jpg',
  'C:\Users\LENOVO\.gemini\antigravity\brain\5f913c85-9df6-42cb-a3a1-de6ebc29694b\.user_uploaded\media_1791859201778_561917b0.jpg'
)
foreach ($p in $imgs) {
  $b = [System.Drawing.Image]::FromFile($p)
  Write-Output "$([System.IO.Path]::GetFileName($p)) -> Width: $($b.Width), Height: $($b.Height)"
  $b.Dispose()
}

