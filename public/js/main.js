(function ($) {
    "use strict";

    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    

    new WOW().init();

    function createSnow() {
        const snow = document.createElement("div");
        snow.classList.add("snowflake");
        snow.innerHTML = "❄"; 
        snow.style.left = Math.random() * window.innerWidth + "px";

        snow.style.fontSize = (Math.random() * 15 + 15) + "px";

        const duration = Math.random() * 3 + 4;
        snow.style.animationDuration = duration + "s";

        document.body.appendChild(snow);

        setTimeout(() => {
            snow.remove();
        }, duration * 1000);
    }

    setInterval(createSnow, 150);

    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });
    
    const $dropdown = $(".dropdown");
    const $dropdownToggle = $(".dropdown-toggle");
    const $dropdownMenu = $(".dropdown-menu");
    const showClass = "show";
    
    $(window).on("load resize", function() {
        if (this.matchMedia("(min-width: 992px)").matches) {
            $dropdown.hover(
            function() {
                const $this = $(this);
                $this.addClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "true");
                $this.find($dropdownMenu).addClass(showClass);
            },
            function() {
                const $this = $(this);
                $this.removeClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "false");
                $this.find($dropdownMenu).removeClass(showClass);
            }
            );
        } else {
            $dropdown.off("mouseenter mouseleave");
        }
    });
    
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });

    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });

})(jQuery);

let cart = {};

document.querySelectorAll('.counter').forEach(counter => {

    const plus = counter.querySelector('.plus');
    const minus = counter.querySelector('.minus');
    const valueDisplay = counter.querySelector('.value');

    plus?.addEventListener('click', function () {
        const stok = parseInt(counter.dataset.stock) || 0;
        let now = parseInt(valueDisplay.innerText) || 0;

        if (now < stok) {
            valueDisplay.innerText = now + 1;
        } else {
            alert("Stok tidak mencukupi");
        }
    });

    minus?.addEventListener('click', function () {
        let now = parseInt(valueDisplay.innerText) || 0;
        if (now > 0) valueDisplay.innerText = now - 1;
    });

});

const orderButton = document.getElementById("orderButton");

if (orderButton) {
    orderButton.addEventListener("click", () => {

        let listHTML = "";
        let totalPrice = 0;
        cart = {};

        document.querySelectorAll(".menu-item").forEach((item) => {
            const qty = parseInt(item.querySelector(".value")?.innerText) || 0;

            if (qty > 0) {
                const name = item.querySelector(".menu-name")?.innerText || '';
                const price = parseInt(item.querySelector(".price")?.dataset.price) || 0;

                cart[item.dataset.id] = qty;
                totalPrice += price * qty;

                listHTML += `${name} (Rp ${price.toLocaleString()}) x ${qty} K<br>`;
            }
        });

        const output = document.getElementById("orderList");
        const confirmBtn = document.getElementById("confirmOrderBtn");

        if (!output) return;

        if (listHTML === "") {
            output.innerHTML = "<p>Tidak ada pesanan.</p>";
            if (confirmBtn) confirmBtn.style.display = "none";
        } else {
            output.innerHTML =
                "<b>Pesanan Kamu:</b><br>" + listHTML +
                `<br><b>Total: Rp ${totalPrice.toLocaleString()} K</b>`;

            if (confirmBtn) confirmBtn.style.display = "inline-block";
        }

    });
}

const confirmOrderBtn = document.getElementById("confirmOrderBtn");

if (confirmOrderBtn) {
    confirmOrderBtn.addEventListener("click", function() {

        if(Object.keys(cart).length === 0){
            alert("Tidak ada pesanan!");
            return;
        }

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrf = csrfMeta ? csrfMeta.content : '';

        if (!csrf) {
            alert("Token CSRF tidak ditemukan!");
            return;
        }

        let ordersArray = [];

        Object.keys(cart).forEach(id => {
            ordersArray.push({
                id: id,
                qty: cart[id]
            });
        });

        fetch("/order", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf
            },
            body: JSON.stringify({ orders: ordersArray })
        })
        .then(res => res.json())
        .then(data => {

            if(!data.success){
                alert(data.message || 'Gagal order');
                return;
            }

            document.querySelectorAll(".value").forEach(v => v.innerText = 0);
            confirmOrderBtn.style.display = "none";

            const orderList = document.getElementById("orderList");
            if (orderList) orderList.innerHTML = "";

            loadOrderHistory(); 

        })
        .catch(err => console.error(err));
    });
}

function loadOrderHistory() {

    const historyEl = document.getElementById("orderHistory");
    const overlay = document.getElementById("qrisOverlay");
    if (!historyEl) return;

    fetch('/order/history')
        .then(res => res.json())
        .then(data => {

            let html = `<h4 class="mt-4">📜 History Order Kamu</h4>`;
            let showQris = false;

            if (!data || data.length === 0) {
                html += `<p>Belum ada order...</p>`;
                historyEl.innerHTML = html;
                overlay.style.display = "none";
                return;
            }

            data.forEach(order => {

                html += `
                <div class="card p-3 mt-2 shadow-sm">
                    <b>Invoice:</b> ${order.kode_order}<br>
                    <b>Status:</b> ${order.status === 'pending' ? 'Belum Bayar' : order.status}<br>
                    <b>Total:</b> Rp ${Number(order.total_harga || 0).toLocaleString()} K<br>
                `;
                    
                    if (order.payment) {
                        html += `
                            <div class="mt-2 text-success">
                                ✅ Bukti pembayaran sudah dikirim
                            </div>
                            <img 
                                src="/storage/${order.payment}" 
                                style="width:100px; cursor:pointer;"
                                onclick="openPaymentImage('/storage/${order.payment}')"
                            >
                        `;
                    } else {
                        html += `
                            <div class="mt-2 text-danger">
                                ❌ Bukti pembayaran belum dikirim
                            </div>
                        `;
                    }

                if (order.status === 'pending') {
                    html += `
                        <button 
                            onclick="openQris(${order.id})"
                            class="btn btn-primary btn-sm mt-2">
                            💳 Bayar (QRIS)
                        </button>
                    `;
                }

                if (order.status === 'confirmed') {
                    html += `
                        <b>Sisa waktu:</b> 
                        <span id="timer-${order.id}"></span><br>
                    `;
                }

                html += `<ul class="mt-2">`;

                (order.items || []).forEach(item => {
                    html += `<li>${item.stok?.nama || ''} (${item.qty} x Rp ${Number(item.harga || 0).toLocaleString()} K)</li>`;
                });

                html += `</ul></div>`;
            });


            historyEl.innerHTML = html;

            if (showQris) {
                overlay.style.display = "flex";
            } else {
                overlay.style.display = "none";
            }

            data.forEach(order => {
                if (order.status === 'confirmed') {
                    startCountdown(
                        order.updated_at,
                        order.estimasi_menit || 20, 
                        `timer-${order.id}`
                    );
                }
            });
        })
        .catch(err => {
            historyEl.innerHTML = `<p class="text-danger">Gagal memuat history</p>`;
            console.error(err);
        });
}


let currentOrderId = null;

function openQris(orderId) {
    currentOrderId = orderId;

    const overlay = document.getElementById("qrisOverlay");
    const qrisText = document.getElementById("qrisText");

    const userNameEl = document.getElementById("userName");
    const userPhoneEl = document.getElementById("userPhone");

    if (!overlay) return;

    const name = userNameEl.dataset.name;
    const phone = userPhoneEl.dataset.phone;

    userNameEl.textContent = name;
    userPhoneEl.textContent = phone;

    fetch('/order/history')
        .then(res => res.json())
        .then(data => {
            const order = data.find(o => o.id == orderId);

            if (order) {
                const total = Number(order.total_harga || 0).toLocaleString('id-ID');
                qrisText.innerText = `Scan untuk bayar\nTotal Harga : Rp ${total}`;
            }
        });

    overlay.style.display = "flex";
}

function closeQris() {
    document.getElementById("qrisOverlay").style.display = "none";
    currentOrderId = null;
}


function fileSelected() {
    const input = document.getElementById("paymentImage");

    if (input.files.length > 0) {
        alert("✅ File dipilih: " + input.files[0].name);
    }
}

function sendPaymentProof() {
    const fileInput = document.getElementById("paymentImage");
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!fileInput || fileInput.files.length === 0) {
        alert("❌ Pilih gambar terlebih dahulu!");
        return;
    }

    if (!currentOrderId) {
        alert("❌ Order tidak ditemukan!");
        return;
    }

    if (!csrf) {
        alert("❌ CSRF token tidak ditemukan!");
        return;
    }

    const formData = new FormData();
    formData.append("image", fileInput.files[0]);
    formData.append("order_id", currentOrderId);

    fetch("/order/upload-payment", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": csrf
        },
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if(res.message){
            alert("✅ " + res.message);
        } else {
            alert("✅ Bukti pembayaran berhasil dikirim!");
        }

        fileInput.value = "";
        closeQris();
    })
    .catch(err => {
        console.error(err);
        alert("❌ Gagal upload bukti pembayaran!");
    });
}

function openPaymentImage(src) {
    document.getElementById("previewImage").src = src;
    document.getElementById("previewModal").style.display = "flex";
}

function closePreview() {
    document.getElementById("previewModal").style.display = "none";
}

function startCountdown(confirmTime, estimasiMenit, elementId) {

    const el = document.getElementById(elementId);
    if (!el || !confirmTime) return;

    const startTime = new Date(confirmTime.replace(' ', 'T')).getTime();

    if (isNaN(startTime)) {
        el.innerText = "Error time";
        return;
    }

    const endTime = startTime + (estimasiMenit * 60 * 1000);

    function updateTimer() {
        const now = Date.now();
        const diff = endTime - now;

        if (diff <= 0) {
            el.innerText = "✅ Pesanan dapat diambil";
            return;
        }

        const minutes = Math.floor(diff / 1000 / 60);
        const seconds = Math.floor((diff / 1000) % 60);

        el.innerText = `${minutes}m ${seconds < 10 ? '0' + seconds : seconds}s`;
    }

    updateTimer();
    setInterval(updateTimer, 1000);
}

document.addEventListener("DOMContentLoaded", function () {
    loadOrderHistory();
});
