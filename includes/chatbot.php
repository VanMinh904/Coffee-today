<div id="chatbot-mini" class="fixed bottom-6 right-6 z-[9999] flex flex-col items-end">
    <div id="chat-box" class="hidden mb-4 w-72 md:w-80 bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.2)] border border-stone-100 overflow-hidden flex flex-col transition-all duration-300 scale-95 origin-bottom-right">
        <div class="bg-[#A12222] p-4 text-white flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="material-symbols-rounded text-sm">robot_2</span>
                <span class="text-[11px] font-bold uppercase tracking-wider">Hỗ trợ Tree Green</span>
            </div>
            <button id="hide-chat" class="opacity-70 hover:opacity-100 transition-opacity">
                <span class="material-symbols-rounded text-sm">close</span>
            </button>
        </div>
        
        <div id="chat-content" class="h-72 overflow-y-auto p-4 bg-[#fdfaf7] text-[13px] space-y-3 custom-scrollbar">
            <div class="bg-white p-3 rounded-2xl rounded-tl-none border border-stone-200 text-stone-700 shadow-sm leading-relaxed">
                Chào bạn! ☕ Mình là trợ lý ảo của **Tree Green Coffee**. Bạn cần hỏi về mã giảm giá hay menu hôm nay không?
            </div>
        </div>

        <div class="p-3 bg-white border-t border-stone-100 flex gap-2">
            <input type="text" id="chat-msg" placeholder="Hỏi về khuyến mãi, menu..." class="flex-1 bg-stone-100 border-none rounded-xl px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#A12222]">
            <button id="chat-send" class="text-[#A12222] p-1">
                <span class="material-symbols-rounded text-xl">send</span>
            </button>
        </div>
    </div>

    <button id="chat-toggle" class="w-14 h-14 bg-[#A12222] rounded-full shadow-lg flex items-center justify-center text-white hover:scale-110 active:scale-95 transition-all">
        <span class="material-symbols-rounded text-2xl">chat</span>
    </button>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
    #chat-box.active { display: flex; transform: scale(1); }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('chat-toggle');
    const box = document.getElementById('chat-box');
    const hide = document.getElementById('hide-chat');
    const input = document.getElementById('chat-msg');
    const send = document.getElementById('chat-send');
    const content = document.getElementById('chat-content');

    btn.addEventListener('click', () => box.classList.toggle('active'));
    hide.addEventListener('click', () => box.classList.remove('active'));

    function getBotResponse(userMsg) {
        const msg = userMsg.toLowerCase();
        
       
        if (msg.includes('khuyến mãi') || msg.includes('mã') || msg.includes('giảm giá') || msg.includes('coupon')) {
            return "Hiện tại quán đang có mã **HIHEHE** giảm 20.000đ cho đơn hàng. Bạn hãy nhập mã ở trang Thanh toán nhé! 🎁";
        }
        
        
        if (msg.includes('menu') || msg.includes('món') || msg.includes('nước') || msg.includes('uống')) {
            return "Tree Green có các món đặc trưng như **Cà phê Muối**, **Salted Caramel** và **Matcha Latte**. Bạn có thể vào mục 'Menu' để xem chi tiết ảnh và giá ạ! ☕";
        }

        
        if (msg.includes('địa chỉ') || msg.includes('ở đâu') || msg.includes('vị trí') || msg.includes('quán')) {
            return "Dạ, quán Tree Green Coffee nằm tại khu vực **Kiến An, Hải Phòng**. Rất mong được đón tiếp bạn ghé chơi! 📍";
        }

       
        if (msg.includes('thành viên') || msg.includes('đăng ký') || msg.includes('tài khoản')) {
            return "Bạn có thể đăng ký thành viên để nhận ưu đãi lên đến **20%** và tích điểm thưởng cho mỗi lần mua hàng đó ạ! ✨";
        }

      
        return "Cảm ơn bạn đã nhắn tin! Để được hỗ trợ nhanh nhất, bạn vui lòng để lại số điện thoại hoặc câu hỏi chi tiết, nhân viên sẽ rep bạn ngay ạ.";
    }

    function sendAction() {
        const val = input.value.trim();
        if(val) {
            
            content.innerHTML += `<div class="flex justify-end"><div class="bg-[#A12222] text-white p-3 rounded-2xl rounded-tr-none max-w-[85%] shadow-sm">${val}</div></div>`;
            input.value = '';
            content.scrollTop = content.scrollHeight;

          
            setTimeout(() => {
                const response = getBotResponse(val);
                content.innerHTML += `<div class="bg-white p-3 rounded-2xl rounded-tl-none border border-stone-200 text-stone-700 shadow-sm leading-relaxed">${response}</div>`;
                content.scrollTop = content.scrollHeight;
            }, 800);
        }
    }

    send.addEventListener('click', sendAction);
    input.addEventListener('keypress', (e) => { if(e.key === 'Enter') sendAction(); });
});
</script>