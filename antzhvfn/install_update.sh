#!/bin/bash

# Quick Installation Script untuk Update Fitur Baru
# Antzhvfn v1.1.0

echo "=================================="
echo "Antzhvfn Update Installation"
echo "Version 1.1.0"
echo "=================================="
echo ""

# Warna untuk output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Function untuk print dengan warna
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

# Cek apakah running sebagai yang sesuai
echo "Memulai instalasi update..."
echo ""

# 1. Backup database
echo "Step 1: Backup Database"
read -p "Apakah Anda ingin backup database terlebih dahulu? (y/n): " backup_choice
if [ "$backup_choice" = "y" ]; then
    read -p "Masukkan database name (default: antzhvfn): " db_name
    db_name=${db_name:-antzhvfn}
    
    read -p "Masukkan MySQL username (default: root): " db_user
    db_user=${db_user:-root}
    
    backup_file="backup_antzhvfn_$(date +%Y%m%d_%H%M%S).sql"
    
    echo "Membuat backup ke $backup_file..."
    mysqldump -u "$db_user" -p "$db_name" > "$backup_file"
    
    if [ $? -eq 0 ]; then
        print_success "Database backup berhasil: $backup_file"
    else
        print_error "Database backup gagal"
        exit 1
    fi
else
    print_warning "Backup database dilewati"
fi
echo ""

# 2. Jalankan migrasi database
echo "Step 2: Menjalankan Database Migrations"
read -p "Masukkan database name (default: antzhvfn): " db_name
db_name=${db_name:-antzhvfn}

read -p "Masukkan MySQL username (default: root): " db_user
db_user=${db_user:-root}

# Migration 1: Add featured_image to writings
echo "Menambahkan kolom featured_image ke tabel writings..."
mysql -u "$db_user" -p "$db_name" << EOF
ALTER TABLE writings 
ADD COLUMN featured_image VARCHAR(255) NULL AFTER content;
EOF

if [ $? -eq 0 ]; then
    print_success "Migration 1: featured_image column berhasil ditambahkan"
else
    print_warning "Migration 1: Kolom mungkin sudah ada atau gagal ditambahkan"
fi

# Migration 2: Add album_name to gallery
echo "Menambahkan kolom album_name ke tabel gallery..."
mysql -u "$db_user" -p "$db_name" << EOF
ALTER TABLE gallery 
ADD COLUMN album_name VARCHAR(255) NULL AFTER filename,
ADD INDEX idx_album_name (album_name);
EOF

if [ $? -eq 0 ]; then
    print_success "Migration 2: album_name column dan index berhasil ditambahkan"
else
    print_warning "Migration 2: Kolom mungkin sudah ada atau gagal ditambahkan"
fi
echo ""

# 3. Buat folder untuk upload
echo "Step 3: Membuat Folder Upload"
mkdir -p public/uploads/writings

if [ $? -eq 0 ]; then
    print_success "Folder public/uploads/writings berhasil dibuat"
else
    print_error "Gagal membuat folder"
fi
echo ""

# 4. Set permissions
echo "Step 4: Set File Permissions"
chmod -R 775 public/uploads/writings
chmod -R 775 public/uploads/gallery

if [ $? -eq 0 ]; then
    print_success "Permissions berhasil di-set"
else
    print_warning "Gagal set permissions - mungkin perlu sudo"
fi
echo ""

# 5. Verifikasi instalasi
echo "Step 5: Verifikasi Instalasi"

# Cek folder
if [ -d "public/uploads/writings" ]; then
    print_success "Folder writings exist"
else
    print_error "Folder writings tidak ditemukan"
fi

# Cek database columns (simplified check)
echo ""
print_success "Instalasi selesai!"
echo ""
echo "=================================="
echo "Next Steps:"
echo "1. Test upload featured image di admin panel"
echo "2. Test upload foto dengan album name"
echo "3. Cek tampilan gallery dengan grid 4 kolom"
echo "4. Test modal Instagram-style di gallery"
echo "5. Test focus mode dengan dekorasi baru"
echo "=================================="
echo ""
echo "Dokumentasi lengkap: UPDATE_DOCUMENTATION.md"
echo ""
