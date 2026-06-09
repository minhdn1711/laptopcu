# ─────────────────────────────────────────────────────────
# WebLaptop – Docker Start Script (PowerShell)
# Chạy: Right-click → Run with PowerShell
# ─────────────────────────────────────────────────────────

$ErrorActionPreference = "Stop"

Write-Host ""
Write-Host "  ██╗    ██╗███████╗██████╗ ██╗      █████╗ ██████╗ ████████╗ ██████╗ ██████╗ " -ForegroundColor Cyan
Write-Host "  ██║    ██║██╔════╝██╔══██╗██║     ██╔══██╗██╔══██╗╚══██╔══╝██╔═══██╗██╔══██╗" -ForegroundColor Cyan
Write-Host "  ██║ █╗ ██║█████╗  ██████╔╝██║     ███████║██████╔╝   ██║   ██║   ██║██████╔╝" -ForegroundColor Cyan
Write-Host "  ╚███╔███╔╝╚════╝  ╚═════╝ ╚══════╝╚══════╝╚═════╝    ╚═╝    ╚══════╝╚═════╝ " -ForegroundColor Cyan
Write-Host ""
Write-Host "  🚀 WebLaptop Docker Setup" -ForegroundColor Green
Write-Host ""

# Kiểm tra Docker
if (-not (Get-Command "docker" -ErrorAction SilentlyContinue)) {
    Write-Host "  ❌ Docker chưa được cài đặt!" -ForegroundColor Red
    Write-Host "  👉 Download tại: https://www.docker.com/products/docker-desktop/" -ForegroundColor Yellow
    Read-Host "Nhấn Enter để thoát"
    exit 1
}

# Kiểm tra Docker đang chạy
try {
    docker info 2>&1 | Out-Null
    Write-Host "  ✅ Docker Desktop đang chạy" -ForegroundColor Green
} catch {
    Write-Host "  ❌ Docker Desktop chưa khởi động. Vui lòng mở Docker Desktop trước!" -ForegroundColor Red
    Read-Host "Nhấn Enter để thoát"
    exit 1
}

# Vào thư mục project
Set-Location $PSScriptRoot

# Load .env
if (Test-Path ".env") {
    Get-Content ".env" | Where-Object { $_ -notmatch '^\s*#' -and $_ -match '=' } | ForEach-Object {
        $parts = $_ -split '=', 2
        [System.Environment]::SetEnvironmentVariable($parts[0].Trim(), $parts[1].Trim())
    }
    Write-Host "  ✅ .env loaded" -ForegroundColor Green
}

$port_wp  = $env:PORT_WP  ?? "8080"
$port_pma = $env:PORT_PMA ?? "8081"

Write-Host ""
Write-Host "  📋 Khởi động services..." -ForegroundColor Yellow

# Pull images mới nhất (lần đầu)
Write-Host "  ⬇️  Pulling Docker images (chỉ cần làm 1 lần)..." -ForegroundColor Cyan
docker-compose pull --quiet

# Build & Start
Write-Host "  🔧 Starting containers..." -ForegroundColor Cyan
docker-compose up -d --remove-orphans

if ($LASTEXITCODE -ne 0) {
    Write-Host "  ❌ Lỗi khi khởi động Docker!" -ForegroundColor Red
    docker-compose logs
    Read-Host "Nhấn Enter để thoát"
    exit 1
}

# Chờ WordPress sẵn sàng
Write-Host ""
Write-Host "  ⏳ Đợi WordPress khởi động (tối đa 60s)..." -ForegroundColor Yellow
$timeout = 60
$elapsed = 0
$ready   = $false

while ($elapsed -lt $timeout) {
    Start-Sleep -Seconds 3
    $elapsed += 3
    try {
        $response = Invoke-WebRequest -Uri "http://localhost:$port_wp/wp-login.php" -TimeoutSec 3 -ErrorAction Stop
        if ($response.StatusCode -eq 200) {
            $ready = $true
            break
        }
    } catch { }
    Write-Host "  ... $elapsed/$timeout`s" -ForegroundColor DarkGray
}

Write-Host ""
if ($ready) {
    Write-Host "  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Green
    Write-Host "  ✅ WebLaptop đã chạy thành công!" -ForegroundColor Green
    Write-Host "  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Green
    Write-Host ""
    Write-Host "  🌐 Website:     http://localhost:$port_wp" -ForegroundColor Cyan
    Write-Host "  ⚙️  WP Admin:    http://localhost:$port_wp/wp-admin/" -ForegroundColor Cyan
    Write-Host "  🛠️  Setup Script: http://localhost:$port_wp/setup.php" -ForegroundColor Cyan
    Write-Host "  🗄️  phpMyAdmin:  http://localhost:$port_pma" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "  📌 Lần đầu cài: Mở Website → Chạy WordPress wizard → Mở setup.php" -ForegroundColor Yellow
    Write-Host ""

    # Mở browser tự động
    $choice = Read-Host "  Mở browser ngay? (Y/n)"
    if ($choice -ne 'n' -and $choice -ne 'N') {
        Start-Process "http://localhost:$port_wp"
    }
} else {
    Write-Host "  ⚠️  WordPress chưa sẵn sàng sau $timeout`s" -ForegroundColor Yellow
    Write-Host "  Kiểm tra logs: docker-compose logs wordpress" -ForegroundColor Gray
}

Write-Host ""
Write-Host "  💡 Lệnh hữu ích:" -ForegroundColor DarkGray
Write-Host "     Xem logs:  docker-compose logs -f wordpress" -ForegroundColor DarkGray
Write-Host "     Dừng:      docker-compose down" -ForegroundColor DarkGray
Write-Host "     Restart:   docker-compose restart wordpress" -ForegroundColor DarkGray
Write-Host "     Vào shell: docker exec -it weblaptop_wp bash" -ForegroundColor DarkGray
Write-Host ""
