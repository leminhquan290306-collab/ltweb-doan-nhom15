import {
    layDanhSachYeuThich,
    xoaYeuThich
} from './yeu-thich.js';

const khung = document.querySelector('#danh-sach-yeu-thich');
const thongBao = document.querySelector('#thong-bao-yeu-thich');

async function taiDanhSachYeuThich() {
    const ids = layDanhSachYeuThich();

    khung.innerHTML = '';

    if (ids.length === 0) {
        thongBao.textContent = 'Bạn chưa có sản phẩm yêu thích nào.';
        return;
    }

    thongBao.textContent = 'Đang tải danh sách...';

    try {
        const thamSo = new URLSearchParams();

        ids.forEach(id => thamSo.append('ids[]', id));

        const response = await fetch(
            `${khung.dataset.apiUrl}?${thamSo.toString()}`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error('Không thể tải danh sách yêu thích.');
        }

        const duLieu = await response.json();

        const sanPhams = duLieu.sanPhams || [];

        const theoId = new Map(
            sanPhams.map(sp => [Number(sp.id), sp])
        );

        const danhSach = ids
            .map(id => theoId.get(Number(id)))
            .filter(Boolean);

        if (danhSach.length === 0) {
            thongBao.textContent = 'Không tìm thấy sản phẩm yêu thích.';
            return;
        }

        thongBao.textContent = `Bạn đang có ${danhSach.length} sản phẩm yêu thích.`;

        danhSach.forEach(hienThiSanPham);

    } catch (loi) {
        console.error(loi);
        thongBao.textContent = 'Có lỗi khi tải danh sách. Vui lòng tải lại trang.';
    }
}

function taoThe(tag, className, noiDung = '') {
    const the = document.createElement(tag);

    if (className) {
        the.className = className;
    }

    the.textContent = noiDung;

    return the;
}

function hienThiSanPham(sp) {
    const card = taoThe('article', 'card');

    if (sp.anh) {
        const figure = document.createElement('figure');
        const img = document.createElement('img');

        img.src = /^https?:\/\//i.test(sp.anh)
            ? sp.anh
            : khung.dataset.imageBase + String(sp.anh).replace(/^\/+/, '');

        img.alt = sp.ten;
        img.className = 'anh-responsive';
        img.loading = 'lazy';

        figure.appendChild(img);
        card.appendChild(figure);
    }

    card.appendChild(
        taoThe('h3', 'card__title', sp.ten)
    );

    card.appendChild(
        taoThe('p', '', `Danh mục: ${sp.ten_danh_muc}`)
    );

    card.appendChild(
        taoThe(
            'p',
            '',
            `Giá: ${Number(sp.gia).toLocaleString('vi-VN')} đ`
        )
    );

    card.appendChild(
        taoThe('p', '', `Số lượng còn: ${sp.ton_kho}`)
    );

    const thaoTac = taoThe('div', 'danh-sach-thao-tac');

    const xemChiTiet = taoThe('a', 'btn btn--chinh', 'Xem chi tiết');
    xemChiTiet.href = `${khung.dataset.detailUrl}/${sp.id}`;
    thaoTac.appendChild(xemChiTiet);

    const nutBoYeuThich = taoThe(
        'button',
        'nut-yeu-thich dang-yeu-thich',
        '❤️ Bỏ yêu thích'
    );

    nutBoYeuThich.type = 'button';

    nutBoYeuThich.addEventListener('click', () => {
        xoaYeuThich(Number(sp.id));
        card.remove();

        const conLai = layDanhSachYeuThich().length;

        thongBao.textContent = conLai > 0
            ? `Bạn đang có ${conLai} sản phẩm yêu thích.`
            : 'Bạn chưa có sản phẩm yêu thích nào.';
    });

    thaoTac.appendChild(nutBoYeuThich);

    if (Number(sp.ton_kho) > 0) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = khung.dataset.cartUrl;
        form.className = 'form-them-gio';

        const token = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        const inputToken = document.createElement('input');
        inputToken.type = 'hidden';
        inputToken.name = '_token';
        inputToken.value = token || '';

        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'id';
        inputId.value = sp.id;

        const inputSoLuong = document.createElement('input');
        inputSoLuong.type = 'hidden';
        inputSoLuong.name = 'so-luong';
        inputSoLuong.value = '1';

        const nutThem = taoThe(
            'button',
            'nut-them-gio',
            '🛒 Thêm vào giỏ'
        );

        nutThem.type = 'submit';

        form.append(inputToken, inputId, inputSoLuong, nutThem);
        thaoTac.appendChild(form);
    }

    card.appendChild(thaoTac);
    khung.appendChild(card);
}

taiDanhSachYeuThich();
