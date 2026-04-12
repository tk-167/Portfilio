<?php
/**
 * Plugin Name: Valorant Banner Popup
 * Description: Hiển thị popup quảng cáo phong cách Valorant trên trang chủ.
 * Version: 1.1
 * Author: Phúc Tiên
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function valorant_banner_popup() {
    if ( ! is_front_page() ) {
        return;
    }
    ?>
    <style>
    #valorant-banner-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(6px);
        display: flex; justify-content: center; align-items: center;
        z-index: 99999;
        transition: opacity 0.4s ease;
    }
    #valorant-banner-content {
        position: relative;
        background: url('/wp-content/uploads/help-you-improve-in-valorant.jpg') center/cover no-repeat; 
        /* Thay đường dẫn bằng hình bạn upload */
        border: 2px solid #ff4655;
        border-radius: 16px;
        padding: 50px 30px;
        text-align: center;
        color: #fff;
        max-width: 600px;
        width: 90%;
        box-shadow: 0 0 25px #ff4655, 0 0 50px #00e0ff;
        animation: popup-appear 0.5s ease;
        font-family: 'Orbitron', sans-serif;
    }
    @keyframes popup-appear {
        from { transform: scale(0.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .valorant-close {
        position: absolute; top: 12px; right: 18px;
        font-size: 28px; cursor: pointer;
        color: #fff; transition: 0.3s;
    }
    .valorant-close:hover { color: #ff4655; transform: rotate(90deg) scale(1.2); }
    .valorant-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 14px 32px;
        background: linear-gradient(45deg, #ff4655, #ff1744);
        color: #fff; text-decoration: none;
        border-radius: 30px;
        font-weight: bold; letter-spacing: 1px;
        box-shadow: 0 0 20px #ff4655;
        transition: 0.3s;
    }
    .valorant-btn:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 0 30px #ff4655;
    }
    .valorant-title {
        font-size: 28px;
        color: #00e0ff;
        text-shadow: 0 0 10px #00e0ff, 0 0 20px #ff4655;
    }
    </style>

    <div id="valorant-banner-overlay">
      <div id="valorant-banner-content">
        <span class="valorant-close" id="valorant-close-btn">&times;</span>
        <h2 class="valorant-title">🔥 VALORANT COMMUNITY 🔥</h2>
        <p style="font-size:16px; line-height:1.6;">
          🎯 Tham gia cộng đồng Valorant Việt<br>
          🚀 Giao lưu, học hỏi chiến thuật<br>
          💎 Chia sẻ kinh nghiệm – Skin hợp pháp<br>
          🕹️ Phong cách Valorant – Đỉnh cao Esports
        </p>
        <a href="https://zalo.me/0905278153" class="valorant-btn">
          ⚡ Tham gia ngay!
        </a>
      </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var overlay = document.getElementById("valorant-banner-overlay");
        var closeBtn = document.getElementById("valorant-close-btn");
        closeBtn.addEventListener("click", function() {
            overlay.style.opacity = "0";
            setTimeout(function(){ overlay.style.display = "none"; }, 300);
        });
        overlay.addEventListener("click", function(event) {
            if (event.target === overlay) {
                overlay.style.opacity = "0";
                setTimeout(function(){ overlay.style.display = "none"; }, 300);
            }
        });
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'valorant_banner_popup' );