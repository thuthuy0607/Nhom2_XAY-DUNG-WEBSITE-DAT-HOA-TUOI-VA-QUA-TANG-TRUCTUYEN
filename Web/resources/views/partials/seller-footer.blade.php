<footer id="seller-footer" class="bg-white border-t border-[#F0DAD6] px-4 sm:px-8 py-4 mt-auto text-xs text-[#9A8580]">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-[#FCEDEA] border border-[#F0DAD6] text-[#DF7788] flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-spa text-sm"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-extrabold text-[#594743]">Bloom &amp; Gift &bull; MayFlower</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FCEDEA] text-[#DF7788] border border-[#F0DAD6]">
                        Khu vực Quản lý Bán hàng (Seller Portal)
                    </span>
                </div>
                <p class="text-[11px] text-[#9A8580] mt-0.5">
                    &copy; {{ date('Y') }} Bloom &amp; Gift. All rights reserved.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] lg:justify-end">
            <button type="button" onclick="document.getElementById('seller-guide-modal')?.classList.remove('hidden'); document.getElementById('seller-guide-modal')?.classList.add('flex');"
                    class="inline-flex items-center gap-1.5 font-bold text-[#DF7788] hover:text-[#D96F83] hover:underline">
                <i class="fa-solid fa-book-open"></i> Hướng dẫn sử dụng
            </button>
            <span class="hidden sm:inline text-[#F0DAD6]">|</span>
            <span class="inline-flex items-center gap-1.5 text-[#594743]">
                <i class="fa-solid fa-phone text-[#DF7788]"></i>
                Hỗ trợ đối tác: <strong>0123 456 789</strong> &bull; support@bloomgift.vn
            </span>
            <span class="hidden sm:inline text-[#F0DAD6]">|</span>
            <span class="px-2.5 py-0.5 rounded-full bg-[#FFF8F5] border border-[#F0DAD6] text-[#594743] font-semibold">
                Phiên bản 1.0.0
            </span>
        </div>
    </div>
</footer>

<!-- Seller Quick Guide Modal -->
<div id="seller-guide-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4" onclick="this.classList.add('hidden'); this.classList.remove('flex');">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] max-w-lg w-full p-6 shadow-2xl space-y-4 text-xs text-[#594743]" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-[#F0DAD6]">
            <h3 class="font-bold text-sm flex items-center gap-2">
                <i class="fa-solid fa-book-open text-[#DF7788]"></i> Hướng dẫn vận hành Kênh Người bán
            </h3>
            <button type="button" onclick="document.getElementById('seller-guide-modal').classList.add('hidden'); document.getElementById('seller-guide-modal').classList.remove('flex');" class="text-[#9A8580] hover:text-[#594743]">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
        <ul class="space-y-2 leading-relaxed">
            <li><strong class="text-[#DF7788]">1. Quản lý sản phẩm:</strong> Thêm mới, chỉnh sửa giá, tồn kho và tải ảnh qua Laravel Storage. Xóa tạm sẽ đưa sản phẩm vào Thùng rác và vẫn giữ nguyên lịch sử đơn hàng.</li>
            <li><strong class="text-[#DF7788]">2. Xử lý đơn hàng:</strong> Kiểm tra thông tin snapshot, bản đồ giao hàng và cập nhật tiến độ từ <code>PENDING</code> &rarr; <code>COMPLETED</code>.</li>
            <li><strong class="text-[#DF7788]">3. Chăm sóc khách hàng:</strong> Phản hồi đánh giá và tư vấn trực tiếp trong Hộp thư Chat khách.</li>
        </ul>
        <div class="pt-2 text-right">
            <button type="button" onclick="document.getElementById('seller-guide-modal').classList.add('hidden'); document.getElementById('seller-guide-modal').classList.remove('flex');"
                    class="px-4 py-2 bg-[#DF7788] hover:bg-[#D96F83] text-white font-bold rounded-xl">
                Đã hiểu
            </button>
        </div>
    </div>
</div>
