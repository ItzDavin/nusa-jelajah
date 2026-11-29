<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaJelajah - Notifications</title>

    <link rel="stylesheet" href="../../styles/users/notification.css">
</head>

<body>

    <div class="profile-container">
        <div class="profile-header">
            <a href="home.php" class="back-btn">Back</a>
        </div>

        <div class="edit-card">
            <h2>Trips & Booking</h2>
            
            <div class="notif-item">
                <div class="notif-info">
                    <h4>Flight Status & Gate Changes</h4>
                    <p>Notifikasi real-time untuk keterlambatan, pembatalan, dan perubahan gerbang keberangkatan.</p>
                </div>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="notif-item">
                <div class="notif-info">
                    <h4>Check-In Reminders</h4>
                    <p>Pengingat 24 jam sebelum penerbangan atau waktu check-in hotel Anda.</p>
                </div>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="notif-item">
                <div class="notif-info">
                    <h4>Booking Confirmation & Receipt</h4>
                    <p>Kode konfirmasi, tiket, dan perubahan rencana perjalanan secara langsung.</p>
                </div>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>

            <h2 style="margin-top: 36px;">Price Alert & Deals</h2>

            <div class="notif-item">
                <div class="notif-info">
                    <h4>Save Flight & Price Drops</h4>
                    <p>Dapatkan notifikasi ketika harga penerbangan pada rute yang Anda pantau mengalami penurunan.</p>
                </div>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="notif-item">
                <div class="notif-info">
                    <h4>Wishlist Hotel Availability</h4>
                    <p>Notifikasi ketika kamar hotel yang tersimpan hampir habis atau tersedia harga khusus.</p>
                </div>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>
        </div>
    </div>

</body>
</html>