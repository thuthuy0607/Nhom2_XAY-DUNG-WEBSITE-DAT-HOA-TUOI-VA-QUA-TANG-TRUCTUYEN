<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Blog / Articles database mock array
     */
    protected function getArticles(): array
    {
        return [
            [
                'slug' => 'cach-cham-soc-hoa-tuoi-de-luon-ruc-ro-lau-hon',
                'title' => 'Cách chăm sóc hoa tươi để luôn rực rỡ lâu hơn',
                'date' => '17/11/2026',
                'author' => 'Florist Specialist',
                'image' => '/storage/decorations/floral-atelier.jpg',
                'summary' => 'Hướng dẫn cắt vát cành 45 độ, thay nước mỗi ngày và bổ sung dưỡng chất chuyên dụng để hoa tươi thắm từ 7 - 10 ngày.',
                'content' => 'Để một bình hoa tươi giữ được vẻ rực rỡ và độ bền lâu nhất, khâu xử lý ban đầu và chăm sóc nguồn nước là yếu tố quan trọng nhất. Hãy dùng dao hoặc kéo sắc cắt tỉa gốc cành hoa dưới góc nghiêng 45 độ để tăng bề mặt hút nước. Sử dụng nước sạch có pha gói dưỡng hoa chuyên dụng chrysal hoặc một thìa đường nhỏ cùng vài giọt nước cốt chanh. Tránh đặt hoa ở nơi có ánh nắng trực tiếp hoặc hướng gió thổi của máy điều hòa.',
            ],
            [
                'slug' => 'bi-quyet-chon-hoa-phu-hop-cho-tung-dip-dac-biet',
                'title' => 'Bí quyết chọn hoa phù hợp cho từng dịp đặc biệt',
                'date' => '15/11/2026',
                'author' => 'Bloom & Gift Stylist',
                'image' => '/storage/banners/hero-wedding-opening.jpg',
                'summary' => 'Khám phá thông điệp của từng loài hoa: Hoa hồng cho tình yêu lãng mạn, hướng dương chúc mừng khai trương và cẩm tú cầu tri ân.',
                'content' => 'Mỗi đóa hoa là một sứ giả chuyển tải cảm xúc. Với dịp khai trương hay chúc mừng tân gia, các lẵng hoa hướng dương kết hợp đồng tiền và lan hồ điệp mang lại năng lượng tài lộc rạng rỡ. Trong khi đó, dịp kỷ niệm hay ngày lễ tình nhân, hoa hồng pastel, hoa tulip nhập khẩu và baby trắng luôn tạo nên khoảnh khắc lãng mạn khó quên.',
            ],
            [
                'slug' => 'goi-y-qua-tang-y-nghia-cho-nguoi-than-yeu',
                'title' => 'Gợi ý quà tặng ý nghĩa cho người thân yêu',
                'date' => '13/11/2026',
                'author' => 'Gift Curator',
                'image' => '/storage/banners/promo-combo.jpg',
                'summary' => 'Sự kết hợp hoàn hảo giữa hoa tươi cắm nghệ thuật và phụ kiện nến thơm, thiệp dập nhũ vàng viết tay.',
                'content' => 'Một món quà chạm tới trái tim người nhận không chỉ bởi giá trị vật chất mà nằm ở sự tinh tế và chu đáo trong cách gửi gắm. Bên cạnh bó hoa tươi tắn, một tấm thiệp viết tay nắn nót những dòng chữ chân thành cùng một chú gấu bông mềm mại hay nến thơm thảo mộc sẽ biến món quà thành một kỷ niệm đáng nhớ.',
            ],
        ];
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact(WeatherService $weatherService)
    {
        $weather = $weatherService->getStoreWeather();
        return view('pages.contact', compact('weather'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ! Bloom & Gift sẽ phản hồi bạn trong thời gian sớm nhất.');
    }

    public function news()
    {
        $articles = $this->getArticles();
        return view('pages.news', compact('articles'));
    }

    public function newsDetail(string $slug)
    {
        $articles = $this->getArticles();
        $article = collect($articles)->firstWhere('slug', $slug);

        if (!$article) {
            abort(404, 'Bài viết không tồn tại.');
        }

        $related = collect($articles)->where('slug', '!=', $slug)->take(2);

        return view('pages.news_detail', compact('article', 'related'));
    }

    public function wishlist()
    {
        $categories = Category::active()->get();
        return view('pages.wishlist', compact('categories'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        return redirect()->back()->with('success', 'Đăng ký nhận ưu đãi thành công! Chúng tôi đã gửi mã voucher giảm 10% đến email của bạn.');
    }
}
