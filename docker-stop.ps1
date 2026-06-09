# Dừng tất cả containers WebLaptop
Set-Location $PSScriptRoot
Write-Host "🛑 Stopping WebLaptop containers..." -ForegroundColor Yellow
docker-compose down
Write-Host "✅ Done. Data vẫn được giữ trong Docker volume." -ForegroundColor Green
