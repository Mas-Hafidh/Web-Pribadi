-- Migration: Add featured_image to writings table
-- Run this SQL in your database

ALTER TABLE writings 
ADD COLUMN featured_image VARCHAR(255) NULL AFTER content;
