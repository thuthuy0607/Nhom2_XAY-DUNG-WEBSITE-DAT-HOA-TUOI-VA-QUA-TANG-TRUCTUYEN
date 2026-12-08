<footer id="admin-footer" class="bg-white border-t border-gray-200 px-4 sm:px-6 py-4 mt-auto text-xs text-gray-500">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-slate-900 text-indigo-400 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-shield-halved text-xs"></i>
            </div>
            <div>
                <p class="font-bold text-gray-800 leading-tight">
                    Bloom &amp; Gift <span class="text-indigo-600 font-semibold">&bull; Admin System</span>
                </p>
                <p class="text-[11px] text-gray-500">
                    &copy; {{ date('Y') }} Bloom &amp; Gift. All rights reserved. &bull; Hệ thống Quản trị Thương mại Điện tử
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-gray-500 md:justify-end">
            <span class="inline-flex items-center gap-1.5">
                <i class="fa-solid fa-headset text-indigo-500"></i>
                Hỗ trợ QT: <strong class="text-gray-700">admin-support@bloomgift.vn</strong> (1900 6868)
            </span>
            <span class="hidden sm:inline text-gray-300">|</span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">
                <i class="fa-solid fa-code-branch text-[10px] text-indigo-600"></i>
                v1.0.0 &bull; Laravel {{ app()->version() }}
            </span>
        </div>
    </div>
</footer>
