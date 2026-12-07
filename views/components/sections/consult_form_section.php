<div class="consult-section">
    <!-- Dải mờ tối chạy ngang phía dưới bên trái trên desktop -->
    <div class="hidden lg:block absolute inset-x-0 bottom-0 h-52 bg-black/45 backdrop-blur-sm border-t border-white/20"
        aria-hidden="true"></div>

    <div class="page-container relative z-10 py-10 md:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end">
            <!-- Cột trái: Thông điệp tư vấn -->
            <div
                class="lg:col-span-7 text-white bg-black/45 backdrop-blur-sm lg:bg-transparent lg:backdrop-blur-none p-6 lg:p-0 lg:pb-4 rounded-xl lg:rounded-none">
                <h2 class="text-3xl md:text-4xl font-bold leading-snug">
                    Kiến tạo không gian sống cùng<br />
                    Đồ Gỗ Lâm Thanh Bình
                </h2>
                <p class="mt-3 text-sm text-white/90 leading-relaxed max-w-lg">
                    Bạn đang tìm kiếm sản phẩm đồ gỗ phù hợp với không gian và nhu cầu sử dụng? Hãy để Lâm Thanh Bình
                    tư vấn mẫu mã, chất liệu và lựa chọn phù hợp dành riêng cho bạn.
                </p>
            </div>

            <!-- Cột phải: Form đăng ký tư vấn -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-xl p-6 md:p-8 shadow-xl">
                    <h3 class="text-lg md:text-xl font-bold uppercase">
                        ĐĂNG KÝ NGAY ĐỂ ĐƯỢC TƯ VẤN
                    </h3>

                    <form class="mt-5 space-y-4" method="POST" action="#">
                        <div>
                            <label for="consult-name" class="block text-sm font-medium">Họ và tên</label>
                            <input id="consult-name" name="name" type="text" required
                                placeholder="Nhập họ và tên..."
                                class="w-full mt-1.5 px-4 py-2.5 text-sm border border-gray-200 rounded-full outline-none focus:border-gray-400" />
                        </div>

                        <div>
                            <label for="consult-phone" class="block text-sm font-medium">Số điện thoại</label>
                            <input id="consult-phone" name="phone" type="tel" required
                                placeholder="Nhập số điện thoại..."
                                class="w-full mt-1.5 px-4 py-2.5 text-sm border border-gray-200 rounded-full outline-none focus:border-gray-400" />
                        </div>

                        <div>
                            <label for="consult-email" class="block text-sm font-medium">Email</label>
                            <input id="consult-email" name="email" type="email" placeholder="Nhập email..."
                                class="w-full mt-1.5 px-4 py-2.5 text-sm border border-gray-200 rounded-full outline-none focus:border-gray-400" />
                        </div>

                        <div>
                            <label for="consult-message" class="block text-sm font-medium">Nội dung</label>
                            <textarea id="consult-message" name="message" rows="4" placeholder="Nhập nội dung..."
                                class="w-full mt-1.5 px-4 py-3 text-sm border border-gray-200 rounded-2xl outline-none focus:border-gray-400 resize-none"></textarea>
                        </div>

                        <button type="submit"
                            class="consult-submit-btn w-full py-3 px-6 rounded-full text-sm font-semibold flex items-center justify-center gap-2.5 hover:opacity-90 transition-opacity">
                            <img src="/assets/images/icons/send.svg" alt="Gửi yêu cầu tư vấn" title="Gửi yêu cầu tư vấn" width="21" height="21" loading="lazy"
                                decoding="async" class="w-5 h-5" />
                            <span>Gửi yêu cầu để được tư vấn</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
