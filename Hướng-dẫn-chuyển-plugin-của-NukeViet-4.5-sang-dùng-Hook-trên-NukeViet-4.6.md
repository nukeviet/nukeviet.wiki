# Hướng dẫn chuyển plugin của NukeViet 4.5 sang dùng Hook trên NukeViet 4.6

Về việc đặt tên vị trí của hook:
Mặc định hệ thống đã tạo các vị trí sau đây:
- sector1: là nơi đặt các hook được thực thi trước khi kết nối vào CSDL (trong includes/mainfile.php)
- sector2: là nơi đặt các hook được thực thi ngay sau khi kết nối CSDL (trong includes/mainfile.php)
- sector3: là nơi đặt các hook được thực thi sau khi đã định hình được nội dung HTML của trang (trong includes/footer.php)
- sector4: là nơi đặt các hook được thực thi trước khi định hình nội dung HTML của trang (trong themes/tên_theme/theme.php)
- sector5: là nơi đặt các hook được thực thi sau khi xác định tư cách thành viên của người dùng (trong index.php)
- modify_global_config: là nơi đặt các hook được thực thi sau khi xác định xong biến $global_config (trong includes/mainfile.php)
- change_site_buffer: là nơi đặt hook cdn_js_css_image.php (trong includes/footer.php)
- check_server: là nơi đặt hook redirect_to_non_www.php (trong includes/mainfile.php)
- get_qr_code: là nơi đặt hook qrcode.php (trong index.php)
- db_slave_connect: là nơi đặt hook mysql_master_slave.php (trong includes/mainfile.php)
- get_rewrite_domain: là nơi đặt hook rewrite_obsolute.php (trong includes/functions.php)
- zalo_webhook: là nơi đặt hook zalo_webhook.php (trong includes/mainfile.php)
Lưu ý khi đặt tên vị trí mới của hook:
1. Tên vị trí của hook được gắn với một vị trí nhất định và là duy nhất
2. Tên vị trí của hook phải theo đúng chuẩn a-zA-Z0-9_
3. Không nên tạo tên mới đối với các vị trí đã được đặt tên, thay vào đó sử dụng luôn tên đã được đặt này
