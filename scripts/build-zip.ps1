param(
  [string]$Version = "1.0.0"
)

$ThemeSlug = "aksara-global"
$DistDir = "dist"
$StageDir = Join-Path $DistDir $ThemeSlug
$ZipFile = Join-Path $DistDir "$ThemeSlug-v$Version.zip"

if (Test-Path $StageDir) { Remove-Item $StageDir -Recurse -Force }
if (Test-Path $ZipFile) { Remove-Item $ZipFile -Force }
New-Item -ItemType Directory -Path $StageDir -Force | Out-Null

$Exclude = @(".git", ".github", "dist", "scripts", ".gitignore", ".editorconfig", "node_modules")
Get-ChildItem -Path . -Force | Where-Object { $Exclude -notcontains $_.Name } | ForEach-Object {
  Copy-Item -Path $_.FullName -Destination $StageDir -Recurse -Force
}

Compress-Archive -Path $StageDir -DestinationPath $ZipFile -Force
Remove-Item $StageDir -Recurse -Force

Write-Host "Rilis WordPress Theme siap diinstal: $ZipFile" -ForegroundColor Green
