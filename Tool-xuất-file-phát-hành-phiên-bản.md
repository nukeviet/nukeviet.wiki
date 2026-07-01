**Yêu cầu:**

- Đã cài Git
- Đã cài Zip

## Hướng dẫn

Trên thư mục bất kỳ tạo file zip-nukeviet.sh (nội dung file bên dưới). Sau đó chạy
- Đầy đủ `bash zip-nukeviet.sh [BRANCH] [VERSION]`
- Hoặc ngắn gọn `bash zip-nukeviet.sh`

Trong đó `[BRANCH]` là tên nhánh trên kho code sẽ xuất ra. `[VERSION]` là tên phiên bản. Ví dụ

```bash
bash zip-nukeviet.sh nukeviet4.4 4.4.07
```

Nếu không chạy lệnh đầy đủ hệ thống sẽ hỏi hai giá trị `[BRANCH]` và `[VERSION]` lúc chạy.

Sau khi hoàn tất bạn sẽ cần quan tâm:
1. File `nukeviet[VERSION]setup.zip` là file đóng gói cài đặt để phát hành.
2. File `release.md` chứa các mã md5, sha1, sha256 để điền vào nội dung phát hành.

**Nội dung file zip-nukeviet.sh:**

```bash
#!/bin/bash

SOURCE="${BASH_SOURCE[0]}"
while [ -h "$SOURCE" ]; do
  TARGET="$(readlink "$SOURCE")"
  if [[ $TARGET == /* ]]; then
    SOURCE="$TARGET"
  else
    DIR="$( dirname "$SOURCE" )"
    SOURCE="$DIR/$TARGET"
  fi
done
DIR="$( cd -P "$( dirname "$SOURCE" )" >/dev/null 2>&1 && pwd )"
DIR_PATH=$PWD

# Kiểm tra ZIP
if ! [ -x "$(command -v zip)" ]; then
    echo "ZIP chưa được cài đặt, xem thêm hướng dẫn tại https://github.com/nukeviet/nukeviet/wiki/Hướng-dẫn-thêm-lệnh-zip-vào-Git-Bash-trên-Windows"
    exit
fi

# Phiên bản
BRANCH=$1
VERSION=$2
if [ -z "$BRANCH" ]; then
    # Nhập và lấy nhánh
    echo -n "Nhập nhánh: "
    read BRANCH
fi
if ! [[ "$BRANCH" =~ ^nukeviet[0-9\.]+$ ]]; then
    echo "Nhánh không hợp lệ"
    exit
fi
if [ -z "$VERSION" ]; then
    # Nhập và lấy phiên bản
    echo -n "Nhập số phiên bản: "
    read VERSION
fi
if ! [[ "$VERSION" =~ ^[4-5]{1}\.[0-9]{1}\.[0-9]{2}$ ]]; then
    echo "Số phiên bản không hợp lệ"
    exit
fi

# Xác định tên file đóng gói
FILENAME="nukeviet"$VERSION"setup.zip"
if [ -f "$DIR_PATH/$FILENAME" ]; then
    rm -f "$DIR_PATH/$FILENAME"
fi
if [ -f "$DIR_PATH/release.md" ]; then
    rm -f "$DIR_PATH/release.md"
fi

# Clone kho code về làm việc
if [ -d "$DIR_PATH/tmp" ]; then
    rm -rf "$DIR_PATH/tmp"
fi
mkdir "$DIR_PATH/tmp"
cd "$DIR_PATH/tmp"
git clone "https://github.com/nukeviet/nukeviet.git" ./nukeviet
cd "$DIR_PATH/tmp/nukeviet"

# Tìm php thấp nhất
PHP_FROM="`grep -iE "php_required_min[^0-9]+[0-9]{1,}\.[0-9]{1,}\.[0-9]{1,}[^\;]+\;" $DIR_PATH/tmp/nukeviet/install/ini.php`"
if [ -z "$PHP_FROM" ]; then
    echo "Không tìm thấy phiên bản php thấp nhất"
    exit
fi
if ! [[ $PHP_FROM =~ ([0-9]{1,})\.([0-9]{1,})\.[0-9]{1,} ]]; then
    echo "Không tìm thấy phiên bản php thấp nhất"
    exit
fi
PHP_FROM="${BASH_REMATCH[1]}.${BASH_REMATCH[2]}"

# Tìm php cao nhất
PHP_TO="`grep -iE "php_allowed_max[^0-9]+[0-9]{1,}\.[0-9]{1,}\.[0-9]{1,}[^\;]+\;" $DIR_PATH/tmp/nukeviet/install/ini.php`"
if [ -z "$PHP_TO" ]; then
    echo "Không tìm thấy phiên bản php cao nhất"
    exit
fi
if ! [[ $PHP_TO =~ ([0-9]{1,})\.([0-9]{1,})\.[0-9]{1,} ]]; then
    echo "Không tìm thấy phiên bản php cao nhất"
    exit
fi
PHP_TO="${BASH_REMATCH[1]}.${BASH_REMATCH[2]}"

# Kiểm tra nhánh có tồn tại hay không
branches=( $(git branch -a | grep "remotes/origin/nukeviet") )
if ! printf '%s\0' "${branches[@]}" | grep -Fxqz -- "remotes/origin/$BRANCH"; then
    echo "Nhánh $BRANCH không tồn tại"
    exit
fi

git checkout "$BRANCH"
rm -rf "$DIR_PATH/tmp/nukeviet/.git"
rm -rf "$DIR_PATH/tmp/nukeviet/.github"
rm -f "$DIR_PATH/tmp/nukeviet/.gitattributes"
rm -f "$DIR_PATH/tmp/nukeviet/.gitignore"
rm -f "$DIR_PATH/tmp/nukeviet/README.md"
rm -f "$DIR_PATH/tmp/nukeviet/SECURITY.md"

mv "$DIR_PATH/tmp/nukeviet/CHANGELOG.txt" "$DIR_PATH/tmp/CHANGELOG.txt"

cat > "$DIR_PATH/tmp/Readme.txt" <<END
Installation instructions NukeViet XXXX1:

1. Unzip the downloaded file.
2. Upload all files and subdirectories in the nukeviet directory to the to the desired location on your web server:
    - If you want to integrate NukeViet into the root of your domain (e.g. http://example.com/), upload all contents of the unzipped nukeviet directory into the root directory of your web server.
    - If you want to have your NukeViet installation in its own subdirectory on your website (e.g. http://example.com/subdir/), create the subdir directory on your server and upload the contents of the unzipped nukeviet directory to the directory via FTP.
3. Access the website by internet browser to install:
    - If you installed NukeViet in the root directory, you should visit: http://example.com/
    - If you installed NukeViet in its own subdirectory called subdir, for example, you should visit: http://example.com/subdir/

Requirements for NukeViet XXXX1:
- OS: Unix (Linux, Ubuntu, Fedora ...) or Windows
- PHP: From PHP XXXX2 to PHP XXXX3
- MySQL: MySQL >= 5.5
Readmore: https://wiki.nukeviet.vn/nukeviet4:setup:requirements

All questions and request assistance please visit website: https://nukeviet.vn
or join forum: https://nukeviet.vn/vi/forum/
        group facebook: http://fb.com/groups/nukeviet/

END

cat > "$DIR_PATH/tmp/Readme_Vietnamese.txt" <<END
Hướng dẫn cài đặt NukeViet XXXX1:

1. Giải nén file tải về.
2. Upload toàn bộ các file và thư mục con trong thư mục "nukeviet" lên vị trí thích hợp trên máy chủ (hosting):
    - Nếu bạn muốn cài đặt NukeViet tại thư mục gốc của website (ví dụ http://example.com/), upload toàn bộ các file và thư mục con trong thư mục "nukeviet" đã giải nén vào thư mục gốc trên máy chủ (hosting) của bạn.
    - Nếu bạn muốn cài đặt NukeViet trong thư mục con trên website (ví dụ http://example.com/subdir/), hãy tạo thư mục con trên máy chủ (hosting) và upload toàn bộ các file và thư mục con trong thư mục "nukeviet" đã giải nén vào thư mục con đã tạo.
3. Truy cập website bằng trình duyệt internet để cài đặt:
    - Nếu bạn cài đặt NukeViet trong thư mục gốc, bạn truy cập: http://example.com/
    - Nếu bạn cài đặt NukeViet trong thư mục con ví dụ subdir, bạn truy cập: http://example.com/subdir/

Yêu cầu cài đặt NukeViet XXXX1:
- Hệ điều hành:  Unix (Linux, Ubuntu, Fedora...) hoặc Windows
- PHP: PHP từ phiên bản XXXX2 đến phiên bản PHP XXXX3
- MySQL: MySQL >= 5.5
Xem thêm tại: https://wiki.nukeviet.vn/nukeviet4:setup:requirements

Mọi thắc mắc và yêu cầu trợ giúp vui lòng truy cập website: https://nukeviet.vn 
hoặc tham gia diễn đàn https://forum.nukeviet.vn
     gia nhập nhóm facebook: http://fb.com/groups/nukeviet/

END

sed -i 's/XXXX1/'$VERSION'/g' $DIR_PATH/tmp/Readme.txt
sed -i 's/XXXX2/'$PHP_FROM'/g' $DIR_PATH/tmp/Readme.txt
sed -i 's/XXXX3/'$PHP_TO'/g' $DIR_PATH/tmp/Readme.txt

sed -i 's/XXXX1/'$VERSION'/g' $DIR_PATH/tmp/Readme_Vietnamese.txt
sed -i 's/XXXX2/'$PHP_FROM'/g' $DIR_PATH/tmp/Readme_Vietnamese.txt
sed -i 's/XXXX3/'$PHP_TO'/g' $DIR_PATH/tmp/Readme_Vietnamese.txt

cd "$DIR_PATH/tmp"
zip -rz "$DIR_PATH/$FILENAME" ./* < "$DIR_PATH/tmp/Readme.txt"
cd "$DIR_PATH"
rm -rf "$DIR_PATH/tmp"

md5=($(md5sum "$DIR_PATH/$FILENAME"))
sha1=($(sha1sum "$DIR_PATH/$FILENAME"))
sha256=($(sha256sum "$DIR_PATH/$FILENAME"))

echo ""
echo "**Checksum $FILENAME:**"
echo "**Checksum $FILENAME:**" >> "$DIR_PATH/release.md"
echo "MD5: \`$md5\`"
echo "MD5: \`$md5\`" >> "$DIR_PATH/release.md"
echo "SHA1: \`$sha1\`"
echo "SHA1: \`$sha1\`" >> "$DIR_PATH/release.md"
echo "SHA-256: \`$sha256\`"
echo "SHA-256: \`$sha256\`" >> "$DIR_PATH/release.md"

```
