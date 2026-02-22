-- Migration: Add album_name to gallery table
-- Run this SQL in your database

ALTER TABLE gallery 
ADD COLUMN album_name VARCHAR(255) NULL AFTER filename,
ADD INDEX idx_album_name (album_name);
