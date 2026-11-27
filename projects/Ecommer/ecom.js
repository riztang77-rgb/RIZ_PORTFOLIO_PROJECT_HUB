/* =========================================================
   RIZZ STORE — ecom.js
   FULL VERSION
   ---------------------------------------------------------
   Fitur:
   - Mobile navigation
   - Scroll animation
   - Scrollspy
   - Hero dots
   - Cart
   - Wishlist
   - Search
   - Newsletter
   - Countdown
   - Testimonials
   - RIZZ STORE account
   - Register
   - Login
   - WhatsApp verification
   - CSRF protection
   - Checkout
   - Order history
   - Logout
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================================
       GLOBAL STATE
    ===================================================== */

    let csrfToken = "";
    let currentUser = null;

    let pendingVerificationUserId = null;

    /* =====================================================
       HELPER
    ===================================================== */

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatRupiah(number) {
        return new Intl.NumberFormat(
            "id-ID",
            {
                style: "currency",
                currency: "IDR",
                minimumFractionDigits: 0
            }
        ).format(Number(number) || 0);
    }

    function normalizePhone(phone) {
        let value = String(phone || "")
            .trim()
            .replace(/[^\d+]/g, "");

        if (value.startsWith("+62")) {
            value = "0" + value.substring(3);
        }

        if (value.startsWith("62")) {
            value = "0" + value.substring(2);
        }

        return value;
    }

    function validPhone(phone) {
        return /^08[1-9][0-9]{8,13}$/.test(
            normalizePhone(phone)
        );
    }

    function showAlert(message) {
        window.alert(message);
    }

    /* =====================================================
       API HELPER
    ===================================================== */

    async function api(url, options = {}) {

        const method =
            options.method || "GET";

        const headers = {
            "Accept": "application/json",
            ...(options.headers || {})
        };

        if (method !== "GET") {
            headers["Content-Type"] =
                "application/json";

            headers["X-CSRF-Token"] =
                csrfToken;
        }

        const response = await fetch(
            url,
            {
                method,
                credentials: "same-origin",
                headers,
                body:
                    options.body !== undefined
                        ? JSON.stringify(options.body)
                        : undefined
            }
        );

        let data = null;

        try {
            data = await response.json();
        } catch {
            throw new Error(
                "Server mengembalikan respons yang tidak valid."
            );
        }

        /*
         * Kalau server mengirim token baru,
         * gunakan token tersebut.
         */
        if (data?.csrf) {
            csrfToken = data.csrf;
        }

        if (!response.ok || data?.ok === false) {

            throw new Error(
                data?.message ||
                "Terjadi kesalahan pada server."
            );
        }

        return data;
    }

    /* =====================================================
       SESSION / CSRF
    ===================================================== */

    async function loadSession() {

        try {

            const response = await fetch(
                "api/session.php",
                {
                    method: "GET",
                    credentials: "same-origin",
                    headers: {
                        "Accept":
                            "application/json"
                    }
                }
            );

            const data =
                await response.json();

            if (!data.ok) {
                throw new Error(
                    "Session tidak valid."
                );
            }

            csrfToken =
                data.csrf || "";

            if (data.logged_in && data.user) {
                currentUser = data.user;
            } else {
                currentUser = null;
            }

            updateAccountUI();

        } catch (error) {

            console.error(
                "Session error:",
                error
            );
        }
    }

    /* =====================================================
       MOBILE NAVIGATION
    ===================================================== */

    const navToggle =
        document.getElementById(
            "navToggle"
        );

    const mainNav =
        document.getElementById(
            "mainNav"
        );

    if (navToggle && mainNav) {

        navToggle.addEventListener(
            "click",
            () => {

                const open =
                    mainNav.classList.toggle(
                        "open"
                    );

                navToggle.classList.toggle(
                    "open",
                    open
                );

                navToggle.setAttribute(
                    "aria-expanded",
                    open
                );
            }
        );

        mainNav
            .querySelectorAll(".nav-link")
            .forEach(link => {

                link.addEventListener(
                    "click",
                    () => {

                        mainNav.classList
                            .remove("open");

                        navToggle.classList
                            .remove("open");

                        navToggle.setAttribute(
                            "aria-expanded",
                            "false"
                        );
                    }
                );
            });
    }

    /* =====================================================
       SCROLL ANIMATION
    ===================================================== */

    const revealElements =
        document.querySelectorAll(
            ".reveal"
        );

    if ("IntersectionObserver" in window) {

        const revealObserver =
            new IntersectionObserver(
                (entries, observer) => {

                    entries.forEach(
                        entry => {

                            if (
                                entry.isIntersecting
                            ) {

                                entry.target
                                    .classList
                                    .add("show");

                                observer.unobserve(
                                    entry.target
                                );
                            }
                        }
                    );
                },
                {
                    threshold: 0.12,
                    rootMargin:
                        "0px 0px -50px 0px"
                }
            );

        revealElements.forEach(
            element => {
                revealObserver.observe(
                    element
                );
            }
        );

    } else {

        revealElements.forEach(
            element => {
                element.classList.add(
                    "show"
                );
            }
        );
    }

    /* =====================================================
       SCROLLSPY
    ===================================================== */

    const sections =
        document.querySelectorAll(
            "main > section[id]"
        );

    const navLinks =
        document.querySelectorAll(
            ".nav-link[data-nav]"
        );

    if (
        sections.length &&
        "IntersectionObserver" in window
    ) {

        const spyObserver =
            new IntersectionObserver(
                entries => {

                    entries.forEach(
                        entry => {

                            if (
                                entry.isIntersecting
                            ) {

                                const id =
                                    entry.target.id;

                                navLinks.forEach(
                                    link => {

                                        link.classList
                                            .toggle(
                                                "active",
                                                link.getAttribute(
                                                    "href"
                                                ) ===
                                                `#${id}`
                                            );
                                    }
                                );
                            }
                        }
                    );
                },
                {
                    rootMargin:
                        "-45% 0px -50% 0px"
                }
            );

        sections.forEach(
            section => {
                spyObserver.observe(
                    section
                );
            }
        );
    }

    /* =====================================================
       HERO DOT
    ===================================================== */

    const dots =
        document.querySelectorAll(
            ".hero-dots .dot"
        );

    let dotIndex = 0;

    if (dots.length) {

        setInterval(
            () => {

                dots[dotIndex]
                    .classList
                    .remove("active");

                dotIndex =
                    (dotIndex + 1) %
                    dots.length;

                dots[dotIndex]
                    .classList
                    .add("active");

            },
            3200
        );
    }

    /* =====================================================
       CART
    ===================================================== */

    let cart = [];

    try {

        cart =
            JSON.parse(
                localStorage.getItem(
                    "rizzCart"
                )
            ) || [];

        if (!Array.isArray(cart)) {
            cart = [];
        }

    } catch {

        cart = [];
    }

    const cartCount =
        document.getElementById(
            "cartCount"
        );

    const cartItems =
        document.getElementById(
            "cartItems"
        );

    const cartTotal =
        document.getElementById(
            "cartTotal"
        );

    const cartBtn =
        document.getElementById(
            "cartBtn"
        );

    const cartModal =
        document.getElementById(
            "cartModal"
        );

    const buyCartBtn =
        document.getElementById(
            "buyCartBtn"
        );

    function saveCart() {

        localStorage.setItem(
            "rizzCart",
            JSON.stringify(cart)
        );
    }

    function updateCartCount() {

        const totalQuantity =
            cart.reduce(
                (total, item) =>
                    total +
                    Number(
                        item.quantity
                    ),
                0
            );

        if (cartCount) {

            cartCount.textContent =
                totalQuantity;

            cartCount.classList
                .remove("bump");

            void cartCount.offsetWidth;

            cartCount.classList
                .add("bump");
        }
    }

    function renderCart() {

        if (!cartItems) {
            return;
        }

        if (!cart.length) {

            cartItems.innerHTML = `
                <div class="empty-cart">
                    Keranjang kamu masih kosong.
                </div>
            `;

            if (cartTotal) {
                cartTotal.textContent =
                    "Rp0";
            }

            if (buyCartBtn) {
                buyCartBtn.disabled = true;
            }

            return;
        }

        cartItems.innerHTML = "";

        let total = 0;

        cart.forEach(
            (item, index) => {

                const price =
                    Number(item.price) || 0;

                const quantity =
                    Number(item.quantity) || 1;

                const subtotal =
                    price * quantity;

                total += subtotal;

                const div =
                    document.createElement(
                        "div"
                    );

                div.className =
                    "cart-item";

                div.innerHTML = `
                    <img
                        src="${escapeHtml(
                            item.image || ""
                        )}"
                        alt="${escapeHtml(
                            item.name
                        )}"
                    >

                    <div class="cart-item-info">
                        <h4>
                            ${escapeHtml(
                                item.name
                            )}
                        </h4>

                        <p>
                            ${formatRupiah(price)}
                        </p>
                    </div>

                    <div class="quantity-controls">

                        <button
                            type="button"
                            data-minus="${index}">
                            −
                        </button>

                        <strong>
                            ${quantity}
                        </strong>

                        <button
                            type="button"
                            data-plus="${index}">
                            +
                        </button>

                    </div>

                    <button
                        type="button"
                        class="remove-cart"
                        data-remove="${index}">
                        Hapus
                    </button>
                `;

                cartItems.appendChild(div);
            }
        );

        if (cartTotal) {

            cartTotal.textContent =
                formatRupiah(total);
        }

        if (buyCartBtn) {

            buyCartBtn.disabled = false;
        }

        cartItems
            .querySelectorAll(
                "[data-minus]"
            )
            .forEach(button => {

                button.addEventListener(
                    "click",
                    () => {

                        const index =
                            Number(
                                button.dataset
                                    .minus
                            );

                        if (!cart[index]) {
                            return;
                        }

                        if (
                            Number(
                                cart[index]
                                    .quantity
                            ) > 1
                        ) {

                            cart[index]
                                .quantity--;

                        } else {

                            cart.splice(
                                index,
                                1
                            );
                        }

                        saveCart();
                        renderCart();
                        updateCartCount();
                    }
                );
            });

        cartItems
            .querySelectorAll(
                "[data-plus]"
            )
            .forEach(button => {

                button.addEventListener(
                    "click",
                    () => {

                        const index =
                            Number(
                                button.dataset
                                    .plus
                            );

                        if (!cart[index]) {
                            return;
                        }

                        if (
                            Number(
                                cart[index]
                                    .quantity
                            ) < 99
                        ) {

                            cart[index]
                                .quantity++;
                        }

                        saveCart();
                        renderCart();
                        updateCartCount();
                    }
                );
            });

        cartItems
            .querySelectorAll(
                "[data-remove]"
            )
            .forEach(button => {

                button.addEventListener(
                    "click",
                    () => {

                        const index =
                            Number(
                                button.dataset
                                    .remove
                            );

                        cart.splice(
                            index,
                            1
                        );

                        saveCart();
                        renderCart();
                        updateCartCount();
                    }
                );
            });
    }

    function addToCart(button) {

        const name =
            button.dataset.product ||
            "";

        const price =
            Number(
                button.dataset.price
            ) || 0;

        if (!name || price <= 0) {
            return;
        }

        const productCard =
            button.closest(
                ".product-card"
            );

        const image =
            productCard
                ?.querySelector("img")
                ?.src || "";

        const existing =
            cart.find(
                item =>
                    item.name === name
            );

        if (existing) {

            existing.quantity =
                Math.min(
                    Number(
                        existing.quantity
                    ) + 1,
                    99
                );

        } else {

            cart.push({
                name,
                price,
                quantity: 1,
                image
            });
        }

        saveCart();
        updateCartCount();
        renderCart();

        button.classList.add(
            "added"
        );

        setTimeout(
            () => {
                button.classList.remove(
                    "added"
                );
            },
            400
        );
    }

    document
        .querySelectorAll(
            "[data-add-cart]"
        )
        .forEach(button => {

            button.addEventListener(
                "click",
                () => {
                    addToCart(button);
                }
            );
        });

    updateCartCount();
    renderCart();

    if (cartBtn && cartModal) {

        cartBtn.addEventListener(
            "click",
            () => {

                cartModal.classList.add(
                    "show"
                );

                renderCart();
            }
        );
    }

    /* =====================================================
       WISHLIST
    ===================================================== */

    let wishlist = [];

    try {

        wishlist =
            JSON.parse(
                localStorage.getItem(
                    "rizzWishlist"
                )
            ) || [];

        if (!Array.isArray(wishlist)) {
            wishlist = [];
        }

    } catch {

        wishlist = [];
    }

    const wishlistCount =
        document.getElementById(
            "wishlistCount"
        );

    const wishlistBtn =
        document.getElementById(
            "wishlistBtn"
        );

    const wishlistModal =
        document.getElementById(
            "wishlistModal"
        );

    const wishlistItems =
        document.getElementById(
            "wishlistItems"
        );

    function saveWishlist() {

        localStorage.setItem(
            "rizzWishlist",
            JSON.stringify(wishlist)
        );
    }

    function updateWishlistCount() {

        if (wishlistCount) {

            wishlistCount.textContent =
                wishlist.length;
        }
    }

    function renderWishlist() {

        if (!wishlistItems) {
            return;
        }

        if (!wishlist.length) {

            wishlistItems.innerHTML = `
                <div class="empty-cart">
                    Belum ada produk yang kamu sukai.
                </div>
            `;

            return;
        }

        wishlistItems.innerHTML =
            wishlist
                .map(
                    (item, index) => `
                    <div class="cart-item">

                        <img
                            src="${escapeHtml(
                                item.image || ""
                            )}"
                            alt="${escapeHtml(
                                item.name
                            )}"
                        >

                        <div class="cart-item-info">

                            <h4>
                                ${escapeHtml(
                                    item.name
                                )}
                            </h4>

                            <p>
                                ${formatRupiah(
                                    item.price
                                )}
                            </p>

                        </div>

                        <button
                            type="button"
                            class="remove-cart"
                            data-wish-remove="${index}">
                            Hapus
                        </button>

                    </div>
                `
                )
                .join("");

        wishlistItems
            .querySelectorAll(
                "[data-wish-remove]"
            )
            .forEach(button => {

                button.addEventListener(
                    "click",
                    () => {

                        const index =
                            Number(
                                button.dataset
                                    .wishRemove
                            );

                        wishlist.splice(
                            index,
                            1
                        );

                        saveWishlist();
                        updateWishlistCount();
                        renderWishlist();
                        updateWishButtons();
                    }
                );
            });
    }

    function updateWishButtons() {

        document
            .querySelectorAll(
                ".wish-btn"
            )
            .forEach(button => {

                const name =
                    button.dataset.product;

                const liked =
                    wishlist.some(
                        item =>
                            item.name ===
                            name
                    );

                button.classList.toggle(
                    "active",
                    liked
                );
            });
    }

    document
        .querySelectorAll(
            ".wish-btn"
        )
        .forEach(button => {

            button.addEventListener(
                "click",
                () => {

                    const name =
                        button.dataset
                            .product;

                    const price =
                        Number(
                            button.dataset
                                .price
                        ) || 0;

                    const productCard =
                        button.closest(
                            ".product-card"
                        );

                    const image =
                        productCard
                            ?.querySelector(
                                "img"
                            )
                            ?.src || "";

                    const existing =
                        wishlist.find(
                            item =>
                                item.name ===
                                name
                        );

                    if (existing) {

                        wishlist =
                            wishlist.filter(
                                item =>
                                    item.name !==
                                    name
                            );

                    } else {

                        wishlist.push({
                            name,
                            price,
                            image
                        });
                    }

                    saveWishlist();
                    updateWishlistCount();
                    updateWishButtons();
                    renderWishlist();
                }
            );
        });

    if (
        wishlistBtn &&
        wishlistModal
    ) {

        wishlistBtn.addEventListener(
            "click",
            () => {

                wishlistModal.classList.add(
                    "show"
                );

                renderWishlist();
            }
        );
    }

    updateWishlistCount();
    updateWishButtons();

    /* =====================================================
       MODAL CLOSE
    ===================================================== */

    document
        .querySelectorAll(
            "[data-close]"
        )
        .forEach(button => {

            button.addEventListener(
                "click",
                () => {

                    const id =
                        button.dataset.close;

                    document
                        .getElementById(id)
                        ?.classList.remove(
                            "show"
                        );
                }
            );
        });

    document
        .querySelectorAll(
            ".modal-overlay"
        )
        .forEach(overlay => {

            overlay.addEventListener(
                "click",
                event => {

                    if (
                        event.target ===
                        overlay
                    ) {

                        overlay.classList
                            .remove("show");
                    }
                }
            );
        });

    /* =====================================================
       ACCOUNT
    ===================================================== */

    const accountBtn =
        document.getElementById(
            "accountBtn"
        );

    const accountModal =
        document.getElementById(
            "accountModal"
        );

    function findAuthElement(
        ...ids
    ) {

        for (const id of ids) {

            const element =
                document.getElementById(id);

            if (element) {
                return element;
            }
        }

        return null;
    }

    function updateAccountUI() {

        if (!accountBtn) {
            return;
        }

        if (currentUser) {

            const name =
                currentUser.name ||
                "Akun";

            accountBtn.setAttribute(
                "title",
                `Akun ${name}`
            );

            accountBtn.dataset.loggedIn =
                "true";

        } else {

            accountBtn.setAttribute(
                "title",
                "Masuk ke RIZZ STORE"
            );

            delete accountBtn.dataset
                .loggedIn;
        }
    }

    function clearAccountModal() {

        if (!accountModal) {
            return;
        }

        const oldDynamic =
            accountModal.querySelector(
                ".rizz-dynamic-auth"
            );

        if (oldDynamic) {
            oldDynamic.remove();
        }
    }

    function createAuthInterface() {

        if (!accountModal) {
            return null;
        }

        clearAccountModal();

        const box =
            accountModal.querySelector(
                ".modal-box"
            ) ||
            accountModal.firstElementChild;

        if (!box) {
            return null;
        }

        /*
         * Jika HTML kamu sudah mempunyai
         * form auth sendiri, gunakan form tersebut.
         */
        const existingLogin =
            document.getElementById(
                "loginForm"
            );

        const existingRegister =
            document.getElementById(
                "registerForm"
            );

        if (
            existingLogin ||
            existingRegister
        ) {
            return box;
        }

        const wrapper =
            document.createElement(
                "div"
            );

        wrapper.className =
            "rizz-dynamic-auth";

        wrapper.innerHTML = `
            <span class="badge-pill">
                AKUN RIZZ STORE
            </span>

            <h2>
                Masuk ke RIZZ STORE
            </h2>

            <p class="modal-subtitle">
                Gunakan akun RIZZ STORE untuk
                menyimpan profil dan seluruh
                riwayat belanja.
            </p>

            <div class="rizz-auth-tabs">

                <button
                    type="button"
                    class="rizz-auth-tab active"
                    id="rizzLoginTab">
                    Login
                </button>

                <button
                    type="button"
                    class="rizz-auth-tab"
                    id="rizzRegisterTab">
                    Daftar
                </button>

            </div>

            <form id="rizzLoginForm">

                <input
                    type="email"
                    id="rizzLoginEmail"
                    placeholder="Email / Gmail"
                    autocomplete="email"
                    required
                >

                <input
                    type="password"
                    id="rizzLoginPassword"
                    placeholder="Password RIZZ STORE"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="submit"
                    class="modal-submit">
                    Login
                </button>

                <p
                    id="rizzLoginMessage"
                    class="saved-user">
                </p>

            </form>

            <form
                id="rizzRegisterForm"
                style="display:none;">

                <input
                    type="text"
                    id="rizzRegisterName"
                    placeholder="Nama Lengkap"
                    maxlength="80"
                    autocomplete="name"
                    required
                >

                <input
                    type="email"
                    id="rizzRegisterEmail"
                    placeholder="Email / Gmail"
                    maxlength="190"
                    autocomplete="email"
                    required
                >

                <input
                    type="tel"
                    id="rizzRegisterPhone"
                    placeholder="Nomor WhatsApp"
                    maxlength="15"
                    autocomplete="tel"
                    required
                >

                <input
                    type="password"
                    id="rizzRegisterPassword"
                    placeholder="Password RIZZ STORE"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <button
                    type="submit"
                    class="modal-submit">
                    Buat Akun
                </button>

                <p
                    id="rizzRegisterMessage"
                    class="saved-user">
                </p>

            </form>
        `;

        box.appendChild(wrapper);

        const loginTab =
            document.getElementById(
                "rizzLoginTab"
            );

        const registerTab =
            document.getElementById(
                "rizzRegisterTab"
            );

        const loginForm =
            document.getElementById(
                "rizzLoginForm"
            );

        const registerForm =
            document.getElementById(
                "rizzRegisterForm"
            );

        if (loginTab) {

            loginTab.addEventListener(
                "click",
                () => {

                    loginForm.style.display =
                        "block";

                    registerForm.style.display =
                        "none";

                    loginTab.classList.add("active");
                    registerTab.classList.remove("active");
                }
            );
        }

        if (registerTab) {

            registerTab.addEventListener(
                "click",
                () => {

                    loginForm.style.display =
                        "none";

                    registerForm.style.display =
                        "block";

                    registerTab.classList.add("active");
                    loginTab.classList.remove("active");
                }
            );
        }

        if (loginForm) {

            loginForm.addEventListener(
                "submit",
                handleLogin
            );
        }

        if (registerForm) {

            registerForm.addEventListener(
                "submit",
                handleRegister
            );
        }

        return box;
    }

    async function handleLogin(event) {

        event.preventDefault();

        const email =
            document.getElementById(
                "rizzLoginEmail"
            )?.value.trim();

        const password =
            document.getElementById(
                "rizzLoginPassword"
            )?.value || "";

        const message =
            document.getElementById(
                "rizzLoginMessage"
            );

        if (!email || !password) {

            if (message) {
                message.textContent =
                    "Email dan password wajib diisi.";
            }

            return;
        }

        if (message) {
            message.textContent =
                "Memproses login...";
        }

        try {

            const data =
                await api(
                    "api/login.php",
                    {
                        method: "POST",
                        body: {
                            email,
                            password
                        }
                    }
                );

            /*
             * Kalau nomor belum diverifikasi,
             * login ditolak oleh server.
             */
            if (
                data.verification_required
            ) {

                pendingVerificationUserId =
                    data.user_id;

                showPhoneVerification(
                    data.user_id,
                    data.phone
                );

                return;
            }

            currentUser =
                data.user || null;

            if (data.csrf) {
                csrfToken =
                    data.csrf;
            }

            updateAccountUI();

            if (message) {
                message.textContent =
                    "Login berhasil.";
            }

            setTimeout(
                () => {

                    accountModal
                        ?.classList
                        .remove("show");

                },
                500
            );

        } catch (error) {

            if (message) {
                message.textContent =
                    error.message;
            }
        }
    }

    async function handleRegister(event) {

        event.preventDefault();

        const name =
            document.getElementById(
                "rizzRegisterName"
            )?.value.trim();

        const email =
            document.getElementById(
                "rizzRegisterEmail"
            )?.value.trim();

        const phone =
            normalizePhone(
                document.getElementById(
                    "rizzRegisterPhone"
                )?.value
            );

        const password =
            document.getElementById(
                "rizzRegisterPassword"
            )?.value || "";

        const message =
            document.getElementById(
                "rizzRegisterMessage"
            );

        if (!name) {

            if (message) {
                message.textContent =
                    "Nama lengkap wajib diisi.";
            }

            return;
        }

        if (!email) {

            if (message) {
                message.textContent =
                    "Email/Gmail wajib diisi.";
            }

            return;
        }

        if (!validPhone(phone)) {

            if (message) {
                message.textContent =
                    "Nomor WhatsApp tidak valid.";
            }

            return;
        }

        if (password.length < 8) {

            if (message) {
                message.textContent =
                    "Password minimal 8 karakter.";
            }

            return;
        }

        if (message) {
            message.textContent =
                "Membuat akun...";
        }

        try {

            const data =
                await api(
                    "api/register.php",
                    {
                        method: "POST",
                        body: {
                            name,
                            email,
                            phone,
                            password
                        }
                    }
                );

            if (
                data.verification_required
            ) {

                pendingVerificationUserId =
                    data.user_id;

                showPhoneVerification(
                    data.user_id,
                    phone,
                    data.development_otp
                );

                return;
            }

            if (message) {
                message.textContent =
                    data.message ||
                    "Akun berhasil dibuat.";
            }

        } catch (error) {

            if (message) {
                message.textContent =
                    error.message;
            }
        }
    }

    function showPhoneVerification(
        userId,
        phone,
        developmentOtp = ""
    ) {

        if (!accountModal) {
            return;
        }

        clearAccountModal();

        const box =
            accountModal.querySelector(
                ".modal-box"
            ) ||
            accountModal.firstElementChild;

        if (!box) {
            return;
        }

        const wrapper =
            document.createElement(
                "div"
            );

        wrapper.className =
            "rizz-dynamic-auth";

        wrapper.innerHTML = `
            <span class="badge-pill">
                VERIFIKASI WHATSAPP
            </span>

            <h2>
                Verifikasi Nomor
            </h2>

            <p class="modal-subtitle">
                Nomor WhatsApp:
                <strong>
                    ${escapeHtml(phone)}
                </strong>
            </p>

            <p class="modal-subtitle">
                Masukkan kode OTP 6 digit
                yang dikirim ke nomor WhatsApp
                kamu.
            </p>

            <form id="rizzVerifyPhoneForm">

                <input
                    type="text"
                    id="rizzVerifyOtp"
                    inputmode="numeric"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    placeholder="Kode OTP 6 digit"
                    autocomplete="one-time-code"
                    required
                >

                <button
                    type="submit"
                    class="modal-submit">
                    Verifikasi Nomor
                </button>

                <p
                    id="rizzVerifyMessage"
                    class="saved-user">
                </p>

            </form>

            ${
                developmentOtp
                    ? `
                    <div
                        style="
                            margin-top:12px;
                            padding:10px;
                            border-radius:10px;
                            border:1px solid var(--line);
                        "
                    >
                        <small>
                            OTP TEST LOKAL:
                        </small>

                        <strong>
                            ${escapeHtml(
                                developmentOtp
                            )}
                        </strong>
                    </div>
                    `
                    : ""
            }
        `;

        box.appendChild(wrapper);

        const form =
            document.getElementById(
                "rizzVerifyPhoneForm"
            );

        if (!form) {
            return;
        }

        form.addEventListener(
            "submit",
            async event => {

                event.preventDefault();

                const otp =
                    document.getElementById(
                        "rizzVerifyOtp"
                    )?.value.trim();

                const message =
                    document.getElementById(
                        "rizzVerifyMessage"
                    );

                if (!/^\d{6}$/.test(otp)) {

                    if (message) {
                        message.textContent =
                            "OTP harus 6 digit.";
                    }

                    return;
                }

                if (message) {
                    message.textContent =
                        "Memverifikasi...";
                }

                try {

                    const data =
                        await api(
                            "api/verify-phone.php",
                            {
                                method: "POST",
                                body: {
                                    user_id:
                                        userId,
                                    otp
                                }
                            }
                        );

                    csrfToken =
                        data.csrf ||
                        csrfToken;

                    currentUser =
                        data.user || null;

                    updateAccountUI();

                    if (message) {
                        message.textContent =
                            data.message ||
                            "Nomor berhasil diverifikasi.";
                    }

                    setTimeout(
                        () => {

                            accountModal
                                ?.classList
                                .remove(
                                    "show"
                                );

                        },
                        700
                    );

                } catch (error) {

                    if (message) {
                        message.textContent =
                            error.message;
                    }
                }
            }
        );
    }

    function showLoggedInAccount() {

        if (!accountModal) {
            return;
        }

        clearAccountModal();

        const box =
            accountModal.querySelector(
                ".modal-box"
            ) ||
            accountModal.firstElementChild;

        if (!box) {
            return;
        }

        const wrapper =
            document.createElement(
                "div"
            );

        wrapper.className =
            "rizz-dynamic-auth";

        wrapper.innerHTML = `
            <span class="badge-pill">
                AKUN RIZZ STORE
            </span>

            <h2>
                Halo,
                ${escapeHtml(
                    currentUser?.name ||
                    "Pelanggan"
                )}
            </h2>

            <p class="modal-subtitle">
                Akun kamu sudah login.
            </p>

            <div
                style="
                    display:flex;
                    flex-direction:column;
                    gap:10px;
                    margin-top:18px;
                "
            >

                <div>
                    <strong>Email</strong>
                    <br>
                    ${escapeHtml(
                        currentUser?.email ||
                        "-"
                    )}
                </div>

                ${
                    currentUser?.phone
                        ? `
                        <div>
                            <strong>
                                WhatsApp
                            </strong>
                            <br>
                            ${escapeHtml(
                                currentUser.phone
                            )}
                        </div>
                        `
                        : ""
                }

            </div>

            <button
                type="button"
                class="modal-submit"
                id="rizzHistoryButton">
                Riwayat Pesanan
            </button>

            <button
                type="button"
                class="modal-submit"
                id="rizzLogoutButton">
                Logout
            </button>

            <p
                class="saved-user"
                id="rizzAccountMessage">
            </p>
        `;

        box.appendChild(wrapper);

        document
            .getElementById(
                "rizzHistoryButton"
            )
            ?.addEventListener(
                "click",
                showOrderHistory
            );

        document
            .getElementById(
                "rizzLogoutButton"
            )
            ?.addEventListener(
                "click",
                logout
            );
    }

    if (accountBtn && accountModal) {

        accountBtn.addEventListener(
            "click",
            () => {

                accountModal.classList.add(
                    "show"
                );

                if (currentUser) {

                    showLoggedInAccount();

                } else {

                    createAuthInterface();
                }
            }
        );
    }

    /* =====================================================
       ORDER HISTORY
    ===================================================== */

    async function showOrderHistory() {

        if (!currentUser) {

            showAlert(
                "Silakan login terlebih dahulu."
            );

            return;
        }

        try {

            const data =
                await api(
                    "api/orders.php",
                    {
                        method: "GET"
                    }
                );

            renderOrderHistory(
                data.orders || []
            );

        } catch (error) {

            showAlert(
                error.message
            );
        }
    }

    function renderOrderHistory(
        orders
    ) {

        if (!accountModal) {
            return;
        }

        clearAccountModal();

        const box =
            accountModal.querySelector(
                ".modal-box"
            ) ||
            accountModal.firstElementChild;

        if (!box) {
            return;
        }

        const wrapper =
            document.createElement(
                "div"
            );

        wrapper.className =
            "rizz-dynamic-auth";

        if (!orders.length) {

            wrapper.innerHTML = `
                <span class="badge-pill">
                    RIWAYAT PESANAN
                </span>

                <h2>
                    Pesanan Saya
                </h2>

                <p class="modal-subtitle">
                    Belum ada pesanan.
                </p>

                <button
                    type="button"
                    class="modal-submit"
                    id="backAccountButton">
                    Kembali
                </button>
            `;

        } else {

            wrapper.innerHTML = `
                <span class="badge-pill">
                    RIWAYAT PESANAN
                </span>

                <h2>
                    Pesanan Saya
                </h2>

                <div
                    style="
                        display:flex;
                        flex-direction:column;
                        gap:12px;
                        margin-top:18px;
                    "
                >

                    ${orders
                        .map(
                            order => `
                            <div
                                style="
                                    padding:14px;
                                    border:1px solid var(--line);
                                    border-radius:12px;
                                "
                            >

                                <strong>
                                    ${escapeHtml(
                                        order.order_no ||
                                        "-"
                                    )}
                                </strong>

                                <br>

                                <small>
                                    ${escapeHtml(
                                        order.status ||
                                        "pending"
                                    )}
                                </small>

                                <div
                                    style="
                                        margin-top:8px;
                                    "
                                >
                                    ${formatRupiah(
                                        order.total
                                    )}
                                </div>

                            </div>
                            `
                        )
                        .join("")}

                </div>

                <button
                    type="button"
                    class="modal-submit"
                    id="backAccountButton">
                    Kembali
                </button>
            `;
        }

        box.appendChild(wrapper);

        document
            .getElementById(
                "backAccountButton"
            )
            ?.addEventListener(
                "click",
                showLoggedInAccount
            );
    }

    /* =====================================================
       LOGOUT
    ===================================================== */

    async function logout() {

        try {

            await api(
                "api/logout.php",
                {
                    method: "POST",
                    body: {}
                }
            );

        } catch (error) {

            console.error(
                "Logout error:",
                error
            );

        } finally {

            currentUser = null;

            /*
             * Ambil CSRF baru dari session
             * setelah logout.
             */
            await loadSession();

            updateAccountUI();

            accountModal
                ?.classList
                .remove("show");

            showAlert(
                "Kamu berhasil logout."
            );
        }
    }

    /* =====================================================
       CHECKOUT MODAL
    ===================================================== */

    let checkoutModal =
        document.getElementById(
            "checkoutModal"
        );

    function ensureCheckoutModal() {

        if (checkoutModal) {
            return checkoutModal;
        }

        /*
         * Kalau HTML belum mempunyai
         * checkout modal, buat otomatis.
         *
         * Tidak mengubah CSS utama.
         */
        checkoutModal =
            document.createElement(
                "div"
            );

        checkoutModal.className =
            "modal-overlay";

        checkoutModal.id =
            "checkoutModal";

        checkoutModal.innerHTML = `
            <div class="modal-box">

                <button
                    class="modal-close"
                    type="button"
                    data-close="checkoutModal">
                    ×
                </button>

                <span class="badge-pill">
                    CHECKOUT
                </span>

                <h2>
                    Data Pengiriman
                </h2>

                <p class="modal-subtitle">
                    Masukkan data diri dan alamat
                    untuk menyelesaikan pesanan.
                </p>

                <form id="rizzCheckoutForm">

                    <input
                        type="text"
                        id="checkoutName"
                        placeholder="Nama Lengkap"
                        maxlength="80"
                        autocomplete="name"
                        required
                    >

                    <input
                        type="tel"
                        id="checkoutPhone"
                        placeholder="Nomor WhatsApp"
                        autocomplete="tel"
                        readonly
                        required
                    >

                    <textarea
                        id="checkoutAddress"
                        placeholder="Alamat Lengkap"
                        maxlength="300"
                        required
                    ></textarea>

                    <input
                        type="text"
                        id="checkoutCity"
                        placeholder="Kota / Kabupaten"
                        maxlength="80"
                        required
                    >

                    <div
                        style="
                            margin-top:14px;
                            padding:14px;
                            border-top:1px solid var(--line);
                            border-bottom:1px solid var(--line);
                        "
                    >

                        <div
                            style="
                                display:flex;
                                justify-content:space-between;
                            "
                        >
                            <span>
                                Total
                            </span>

                            <strong
                                id="checkoutTotal">
                                Rp0
                            </strong>
                        </div>

                    </div>

                    <div
                        style="
                            display:grid;
                            grid-template-columns:1fr 1fr;
                            gap:10px;
                            margin-top:15px;
                        "
                    >

                        <button
                            type="button"
                            class="modal-submit"
                            id="cancelOrderButton">
                            Batalkan Pesanan
                        </button>

                        <button
                            type="submit"
                            class="modal-submit">
                            Checkout
                        </button>

                    </div>

                    <p
                        id="checkoutMessage"
                        class="saved-user">
                    </p>

                </form>

            </div>
        `;

        document.body.appendChild(
            checkoutModal
        );

        checkoutModal
            .querySelector(
                "[data-close]"
            )
            ?.addEventListener(
                "click",
                () => {

                    checkoutModal
                        .classList
                        .remove("show");
                }
            );

        checkoutModal.addEventListener(
            "click",
            event => {

                if (
                    event.target ===
                    checkoutModal
                ) {

                    checkoutModal
                        .classList
                        .remove("show");
                }
            }
        );

        document
            .getElementById(
                "cancelOrderButton"
            )
            ?.addEventListener(
                "click",
                () => {

                    checkoutModal
                        .classList
                        .remove("show");
                }
            );

        document
            .getElementById(
                "rizzCheckoutForm"
            )
            ?.addEventListener(
                "submit",
                submitCheckout
            );

        return checkoutModal;
    }

    function openCheckout() {

        if (!cart.length) {
            return;
        }

        if (!currentUser) {

            showAlert(
                "Kamu harus login ke akun RIZZ STORE terlebih dahulu."
            );

            accountModal
                ?.classList
                .add("show");

            createAuthInterface();

            return;
        }

        if (
            currentUser.phone_verified ===
                false ||
            currentUser.phone_verified ===
                0
        ) {

            showAlert(
                "Nomor WhatsApp kamu belum diverifikasi."
            );

            return;
        }

        const modal =
            ensureCheckoutModal();

        const nameInput =
            document.getElementById(
                "checkoutName"
            );

        const phoneInput =
            document.getElementById(
                "checkoutPhone"
            );

        const totalInput =
            document.getElementById(
                "checkoutTotal"
            );

        if (nameInput) {

            nameInput.value =
                currentUser.name || "";
        }

        if (phoneInput) {

            /*
             * Nomor dibuat readonly.
             *
             * User tidak bisa mengganti
             * nomor checkout melalui form.
             */
            phoneInput.value =
                currentUser.phone || "";
        }

        if (totalInput) {

            const total =
                cart.reduce(
                    (sum, item) =>
                        sum +
                        (
                            Number(
                                item.price
                            ) *
                            Number(
                                item.quantity
                            )
                        ),
                    0
                );

            totalInput.textContent =
                formatRupiah(total);
        }

        modal.classList.add(
            "show"
        );
    }

    async function submitCheckout(
        event
    ) {

        event.preventDefault();

        if (!currentUser) {

            showAlert(
                "Silakan login terlebih dahulu."
            );

            return;
        }

        if (!cart.length) {

            showAlert(
                "Keranjang masih kosong."
            );

            return;
        }

        const name =
            document.getElementById(
                "checkoutName"
            )?.value.trim();

        const phone =
            normalizePhone(
                document.getElementById(
                    "checkoutPhone"
                )?.value
            );

        const address =
            document.getElementById(
                "checkoutAddress"
            )?.value.trim();

        const city =
            document.getElementById(
                "checkoutCity"
            )?.value.trim();

        const message =
            document.getElementById(
                "checkoutMessage"
            );

        if (!name) {

            if (message) {
                message.textContent =
                    "Nama lengkap wajib diisi.";
            }

            return;
        }

        if (!validPhone(phone)) {

            if (message) {
                message.textContent =
                    "Nomor WhatsApp tidak valid.";
            }

            return;
        }

        /*
         * CEK DI CLIENT.
         *
         * Server juga wajib melakukan pengecekan
         * yang sama. Client tidak boleh dipercaya
         * sebagai satu-satunya keamanan.
         */
        if (
            normalizePhone(
                currentUser.phone
            ) !== phone
        ) {

            if (message) {
                message.textContent =
                    "Nomor WhatsApp checkout harus sama dengan nomor akun.";
            }

            return;
        }

        if (!address) {

            if (message) {
                message.textContent =
                    "Alamat wajib diisi.";
            }

            return;
        }

        if (!city) {

            if (message) {
                message.textContent =
                    "Kota/Kabupaten wajib diisi.";
            }

            return;
        }

        if (message) {
            message.textContent =
                "Menyimpan pesanan...";
        }

        /*
         * Jangan kirim harga sebagai sumber
         * kebenaran. PHP harus mengambil harga
         * dari database.
         */
        const items =
            cart.map(
                item => ({
                    name:
                        item.name,
                    quantity:
                        Number(
                            item.quantity
                        )
                })
            );

        try {

            const data =
                await api(
                    "api/checkout.php",
                    {
                        method: "POST",
                        body: {
                            name,
                            phone,
                            address,
                            city,
                            items
                        }
                    }
                );

            if (message) {

                message.textContent =
                    data.message ||
                    "Pesanan berhasil dibuat.";
            }

            /*
             * Hanya kosongkan keranjang
             * setelah server berhasil membuat
             * pesanan.
             */
            cart = [];

            saveCart();
            updateCartCount();
            renderCart();

            setTimeout(
                () => {

                    checkoutModal
                        ?.classList
                        .remove("show");

                    cartModal
                        ?.classList
                        .remove("show");

                    showAlert(
                        "Pesanan berhasil dibuat!\n\n" +
                        "Nomor pesanan: " +
                        (
                            data.order_no ||
                            "-"
                        )
                    );

                },
                500
            );

        } catch (error) {

            if (message) {
                message.textContent =
                    error.message;
            }
        }
    }

    if (buyCartBtn) {

        buyCartBtn.addEventListener(
            "click",
            openCheckout
        );
    }

    /* =====================================================
       SEARCH
    ===================================================== */

    const searchInput =
        document.getElementById(
            "searchInput"
        );

    const searchButton =
        document.getElementById(
            "searchButton"
        );

    function searchProducts() {

        if (!searchInput) {
            return;
        }

        const keyword =
            searchInput.value
                .toLowerCase()
                .trim();

        const products =
            document.querySelectorAll(
                ".product-card"
            );

        products.forEach(
            product => {

                const name =
                    (
                        product.dataset
                            .name ||
                        product.querySelector(
                            "h3"
                        )?.textContent ||
                        ""
                    )
                        .toLowerCase();

                if (
                    keyword === "" ||
                    name.includes(keyword)
                ) {

                    product.classList
                        .remove(
                            "search-hidden"
                        );

                } else {

                    product.classList
                        .add(
                            "search-hidden"
                        );
                }
            }
        );

        if (keyword) {

            document
                .getElementById(
                    "bestselling"
                )
                ?.scrollIntoView({
                    behavior: "smooth"
                });
        }
    }

    if (searchButton) {

        searchButton.addEventListener(
            "click",
            searchProducts
        );
    }

    if (searchInput) {

        searchInput.addEventListener(
            "keydown",
            event => {

                if (
                    event.key ===
                    "Enter"
                ) {

                    event.preventDefault();

                    searchProducts();
                }
            }
        );
    }

    /* =====================================================
       NEWSLETTER
    ===================================================== */

    const newsletterForm =
        document.getElementById(
            "newsletterForm"
        );

    const newsletterSuccess =
        document.getElementById(
            "newsletterSuccess"
        );

    if (newsletterForm) {

        newsletterForm.addEventListener(
            "submit",
            event => {

                event.preventDefault();

                const email =
                    document
                        .getElementById(
                            "emailInput"
                        )
                        ?.value
                        .trim();

                if (!email) {

                    showAlert(
                        "Masukkan email terlebih dahulu."
                    );

                    return;
                }

                localStorage.setItem(
                    "rizzEmail",
                    email
                );

                newsletterSuccess
                    ?.classList
                    .add("show");

                newsletterForm.reset();

                setTimeout(
                    () => {

                        newsletterSuccess
                            ?.classList
                            .remove(
                                "show"
                            );

                    },
                    4000
                );
            }
        );
    }

    /* =====================================================
       COUNTDOWN
    ===================================================== */

    const cdDays =
        document.getElementById(
            "cd-days"
        );

    const cdHours =
        document.getElementById(
            "cd-hours"
        );

    const cdMins =
        document.getElementById(
            "cd-mins"
        );

    const cdSecs =
        document.getElementById(
            "cd-secs"
        );

    if (
        cdDays &&
        cdHours &&
        cdMins &&
        cdSecs
    ) {

        let totalSeconds =
            (2 * 24 * 3600) +
            (14 * 3600) +
            (36 * 60) +
            45;

        const pad =
            number =>
                String(number)
                    .padStart(2, "0");

        function updateCountdown() {

            if (totalSeconds <= 0) {

                totalSeconds =
                    (2 * 24 * 3600) +
                    (14 * 3600) +
                    (36 * 60) +
                    45;
            }

            totalSeconds--;

            const days =
                Math.floor(
                    totalSeconds /
                    86400
                );

            const hours =
                Math.floor(
                    (
                        totalSeconds %
                        86400
                    ) / 3600
                );

            const mins =
                Math.floor(
                    (
                        totalSeconds %
                        3600
                    ) / 60
                );

            const secs =
                totalSeconds %
                60;

            cdDays.textContent =
                pad(days);

            cdHours.textContent =
                pad(hours);

            cdMins.textContent =
                pad(mins);

            cdSecs.textContent =
                pad(secs);
        }

        updateCountdown();

        setInterval(
            updateCountdown,
            1000
        );
    }

    /* =====================================================
       TESTIMONIAL
    ===================================================== */

    const testiGrid =
        document.querySelector(
            ".testi-grid"
        );

    const prevBtn =
        document.getElementById(
            "testiPrev"
        );

    const nextBtn =
        document.getElementById(
            "testiNext"
        );

    function shiftTestimonials(
        direction
    ) {

        if (!testiGrid) {
            return;
        }

        const cards =
            Array.from(
                testiGrid.children
            );

        if (!cards.length) {
            return;
        }

        if (
            direction ===
            "next"
        ) {

            testiGrid.appendChild(
                cards[0]
            );

        } else {

            testiGrid.insertBefore(
                cards[cards.length - 1],
                cards[0]
            );
        }
    }

    if (prevBtn) {

        prevBtn.addEventListener(
            "click",
            () => {

                shiftTestimonials(
                    "prev"
                );
            }
        );
    }

    if (nextBtn) {

        nextBtn.addEventListener(
            "click",
            () => {

                shiftTestimonials(
                    "next"
                );
            }
        );
    }

    /* =====================================================
       HEADER SHADOW
    ===================================================== */

    const header =
        document.getElementById(
            "siteHeader"
        );

    function headerScroll() {

        if (!header) {
            return;
        }

        header.style.boxShadow =
            window.scrollY > 8
                ? "0 12px 30px -22px rgba(0,0,0,.8)"
                : "none";
    }

    document.addEventListener(
        "scroll",
        headerScroll,
        {
            passive: true
        }
    );

    headerScroll();

    /* =====================================================
       START SESSION
    ===================================================== */

    loadSession();

});