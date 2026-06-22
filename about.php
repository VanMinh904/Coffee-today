<?php 
ob_start();
session_start();
include 'includes/header.php'; 
?>

<main class="bg-white min-h-screen">
    <section class="relative py-24 bg-orange-50/50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative z-10">
                <span class="text-orange-600 font-black uppercase tracking-widest text-sm mb-4 block">Về chúng tôi</span>
                <h1 class="text-5xl md:text-7xl font-black text-stone-900 mb-6 tracking-tighter leading-tight">
                    Hành trình tìm lại <br>
                    <span class="text-orange-600 italic">vị Xanh</span> nguyên bản.
                </h1>
                <p class="text-stone-500 text-lg leading-relaxed mb-8 max-w-lg">
                    Tại Tree Green Coffee, chúng tôi không chỉ bán cà phê. Chúng tôi mang đến sự kết nối giữa con người và thiên nhiên thông qua từng hạt Arabica tuyển chọn.
                </p>
                <div class="flex items-center gap-6">
                    <div class="flex -space-x-4">
                        <img class="w-12 h-12 rounded-full border-4 border-white object-cover" src="images/user1.jpg" onerror="this.src='https://i.pravatar.cc/100?img=1'">
                        <img class="w-12 h-12 rounded-full border-4 border-white object-cover" src="images/user2.jpg" onerror="this.src='https://i.pravatar.cc/100?img=2'">
                        <img class="w-12 h-12 rounded-full border-4 border-white object-cover" src="images/user3.jpg" onerror="this.src='https://i.pravatar.cc/100?img=3'">
                    </div>
                    <p class="text-sm font-bold text-stone-900">+1,000 Khách hàng tin yêu mỗi tháng</p>
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -inset-4 bg-orange-200/50 rounded-[4rem] rotate-3"></div>
                <img src="images/about-hero.jpg" class="relative rounded-[3rem] w-full h-[500px] object-cover shadow-2xl" 
                     onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=1000'">
            </div>
        </div>
    </section>

    <section class="py-24 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div class="group p-10 bg-white border border-stone-100 rounded-[2.5rem] hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                    <span class="material-symbols-rounded text-3xl">eco</span>
                </div>
                <h3 class="text-2xl font-black text-stone-900 mb-4">Nguồn gốc sạch</h3>
                <p class="text-stone-400 leading-relaxed">Hạt cà phê được thu hoạch trực tiếp từ các trang trại đạt chuẩn hữu cơ tại vùng cao nguyên.</p>
            </div>

            <div class="group p-10 bg-stone-900 text-white border border-stone-800 rounded-[2.5rem] hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-orange-500 text-white rounded-2xl flex items-center justify-center mb-8">
                    <span class="material-symbols-rounded text-3xl">skillet</span>
                </div>
                <h3 class="text-2xl font-black mb-4">Rang xay thủ công</h3>
                <p class="text-stone-400 leading-relaxed">Chúng tôi rang từng mẻ nhỏ mỗi ngày để đảm bảo giữ trọn vẹn hương vị tươi mới nhất.</p>
            </div>

            <div class="group p-10 bg-white border border-stone-100 rounded-[2.5rem] hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-green-600 group-hover:text-white transition-colors">
                    <span class="material-symbols-rounded text-3xl">local_cafe</span>
                </div>
                <h3 class="text-2xl font-black text-stone-900 mb-4">Phục vụ tận tâm</h3>
                <p class="text-stone-400 leading-relaxed">Đội ngũ Barista am hiểu kiến thức và luôn lắng nghe khẩu vị của từng khách hàng.</p>
            </div>
        </div>
    </section>

    <section class="py-20 bg-stone-950 text-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl md:text-5xl font-black text-orange-500 mb-2 tracking-tighter">1+</div>
                <p class="text-stone-400 text-sm font-bold uppercase tracking-widest">Năm kinh nghiệm</p>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-black text-orange-500 mb-2 tracking-tighter">1</div>
                <p class="text-stone-400 text-sm font-bold uppercase tracking-widest">Cửa hàng chính</p>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-black text-orange-500 mb-2 tracking-tighter">15k</div>
                <p class="text-stone-400 text-sm font-bold uppercase tracking-widest">Cốc cà phê mỗi tháng</p>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-black text-orange-500 mb-2 tracking-tighter">100%</div>
                <p class="text-stone-400 text-sm font-bold uppercase tracking-widest">Hạt Arabica chuẩn</p>
            </div>
        </div>
    </section>
    
    <section class="py-24 text-center">
        <h2 class="text-4xl font-black text-stone-900 mb-6">Bạn đã sẵn sàng thưởng thức?</h2>
        <a href="menu.php" class="inline-flex items-center gap-3 bg-orange-600 text-white px-10 py-5 rounded-full font-black hover:bg-stone-900 transition-all hover:scale-105 active:scale-95 shadow-xl shadow-orange-200">
            KHÁM PHÁ THỰC ĐƠN NGAY <span class="material-symbols-rounded">east</span>
        </a>
    </section>
</main>
<?php include 'includes/chatbot.php'; ?>
<?php 
include 'includes/footer.php';
ob_end_flush();
?>