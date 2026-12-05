import {
    laYeuThich,
    themYeuThich,
    xoaYeuThich
} from './yeu-thich.js';

function capNhatNut(nut) {
    const id = Number(nut.dataset.id);

    if (!Number.isInteger(id) || id <= 0) {
        return;
    }

    const daYeuThich = laYeuThich(id);

    nut.textContent = daYeuThich ? '❤️ Đã yêu thích' : '♡ Yêu thích';
    nut.setAttribute('aria-pressed', String(daYeuThich));
    nut.classList.toggle('dang-yeu-thich', daYeuThich);
}

document.querySelectorAll('[data-nut-yeu-thich]').forEach(capNhatNut);

document.addEventListener('click', (suKien) => {
    const nut = suKien.target.closest('[data-nut-yeu-thich]');

    if (!nut) {
        return;
    }

    const id = Number(nut.dataset.id);

    if (!Number.isInteger(id) || id <= 0) {
        return;
    }

    if (laYeuThich(id)) {
        xoaYeuThich(id);
    } else {
        themYeuThich(id);
    }

    capNhatNut(nut);
});
