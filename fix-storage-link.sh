#!/bin/bash

# Fix Storage Link Script for Blogly
# This script ensures the storage symbolic link is working correctly

echo "🔧 Fixing storage link for Blogly..."

# Remove existing storage link if it exists
if [ -L "public/storage" ] || [ -d "public/storage" ]; then
    echo "📁 Removing existing storage link..."
    rm -rf public/storage
fi

# Create new storage link
echo "🔗 Creating new storage link..."
ln -sf ../storage/app/public public/storage

# Verify the link was created
if [ -L "public/storage" ]; then
    echo "✅ Storage link created successfully!"

    # Count files in storage
    STORAGE_COUNT=$(find storage/app/public/posts/ -type f 2>/dev/null | wc -l)
    PUBLIC_COUNT=$(find public/storage/posts/ -type f 2>/dev/null | wc -l)

    echo "📊 Storage files: $STORAGE_COUNT"
    echo "📊 Public files: $PUBLIC_COUNT"

    if [ "$STORAGE_COUNT" -eq "$PUBLIC_COUNT" ]; then
        echo "✅ All files are accessible via public storage!"
    else
        echo "⚠️  File count mismatch - some files may not be accessible"
    fi
else
    echo "❌ Failed to create storage link!"
    exit 1
fi

echo "🎉 Storage link fix completed!"
