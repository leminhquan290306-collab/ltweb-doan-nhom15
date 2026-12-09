/*
 * yeu-thich.js
 * Quản lý danh sách sản phẩm yêu thích.
 * - Đã đăng nhập: lưu theo tài khoản trong database.
 * - Chưa đăng nhập: lưu bằng localStorage.
 */

const TEN_KHOA_LUU_TRU = 'sanPhamYeuThich';
const daDangNhap = document.body?.dataset.authenticated === '1';

let danhSachYeuThich = [];

function layDanhSachTuLocalStorage() {
    try {
        const duLieu = localStorage.getItem(TEN_KHOA_LUU_TRU);

        if (!duLieu) {
            return [];
        }

        const danhSach = JSON.parse(duLieu);

        return Array.isArray(danhSach)
            ? danhSach.map(Number).filter(id => Number.isInteger(id) && id > 0)
            : [];
    } catch (loi) {
        console.error('Lỗi đọc danh sách yêu thích:', loi);
        return [];
    }
}

function luuDanhSachLocalStorage() {
    localStorage.setItem(
        TEN_KHOA_LUU_TRU,
        JSON.stringify(danhSachYeuThich)
    );
}

async function khoiTaoYeuThich() {
    if (!daDangNhap) {
        danhSachYeuThich = layDanhSachTuLocalStorage();
        return;
    }

    try {
        const phanHoi = await fetch('/api/yeu-thich/cua-toi', {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        });

        if (!phanHoi.ok) {
            throw new Error('Không thể tải danh sách yêu thích.');
        }

        const duLieu = await phanHoi.json();

        danhSachYeuThich = Array.isArray(duLieu.ids)
            ? duLieu.ids.map(Number).filter(id => Number.isInteger(id) && id > 0)
            : [];
    } catch (loi) {
        console.error('Lỗi tải yêu thích từ tài khoản:', loi);
        danhSachYeuThich = [];
    }
}

async function luuYeuThichLenMayChu() {
    if (!daDangNhap) {
        luuDanhSachLocalStorage();
        return;
    }

    try {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        const phanHoi = await fetch('/api/yeu-thich/cua-toi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken || ''
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                ids: danhSachYeuThich
            })
        });

        if (!phanHoi.ok) {
            throw new Error('Không thể lưu danh sách yêu thích.');
        }
    } catch (loi) {
        console.error('Lỗi lưu yêu thích:', loi);
    }
}

function layDanhSachYeuThich() {
    return [...danhSachYeuThich];
}

function luuDanhSachYeuThich(danhSach) {
    danhSachYeuThich = [...danhSach];
    void luuYeuThichLenMayChu();
}

function themYeuThich(id) {
    id = Number(id);

    if (!danhSachYeuThich.includes(id)) {
        danhSachYeuThich.push(id);
        void luuYeuThichLenMayChu();
    }

    capNhatSoLuongYeuThich();
}

function xoaYeuThich(id) {
    id = Number(id);

    danhSachYeuThich = danhSachYeuThich.filter(
        sanPhamId => sanPhamId !== id
    );

    void luuYeuThichLenMayChu();

    capNhatSoLuongYeuThich();
}

function laYeuThich(id) {
    return danhSachYeuThich.includes(Number(id));
}

function capNhatSoLuongYeuThich() {
    const cacBoDem = document.querySelectorAll(
        '[data-so-luong-yeu-thich]'
    );

    const soLuong = danhSachYeuThich.length;

    cacBoDem.forEach(boDem => {
        boDem.textContent = String(soLuong);
    });
}

// Chờ tải danh sách từ database xong rồi mới cho các module khác sử dụng.
await khoiTaoYeuThich();

capNhatSoLuongYeuThich();

export {
    layDanhSachYeuThich,
    themYeuThich,
    xoaYeuThich,
    laYeuThich,
    capNhatSoLuongYeuThich,
    luuDanhSachYeuThich
};
