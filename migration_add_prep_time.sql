-- Migration: Add prep_time and portions columns to existing database
-- Run this only if you already have a database without these columns.
-- If running from scratch, use maroc_food_lovers.sql instead.

ALTER TABLE recipes ADD COLUMN prep_time INT AFTER instructions;
ALTER TABLE recipes ADD COLUMN portions INT AFTER cook_time;
