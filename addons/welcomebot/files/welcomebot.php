<script data-cfasync="false">
function triggerWelcomeBot() {
    // إرسال طلب صامت لملف البوت
    $.post('addons/welcomebot/system/run.php', { welcome_check: 1, token: utk });
}

$(document).ready(function(){
    // التشغيل عند تحديث الصفحة إذا كان العضو داخل الغرفة فعلياً
    triggerWelcomeBot();
});

// الاستماع لطلبات الأجاكس في الشات لالتقاط لحظة دخول غرفة جديدة
$(document).ajaxSuccess(function(event, xhr, settings) {
    if (settings.data && typeof settings.data === 'string') {
        // إذا كان الطلب هو دخول غرفة عادية، أو غرفة برقم سري، أو إنشاء غرفة جديدة
        if (settings.data.includes('acu_join_room') || settings.data.includes('acu_join_proom') || settings.data.includes('user_add_room')) {
            // ننتظر ثانيتين حتى يكتمل الدخول ثم نشغل البوت
            setTimeout(triggerWelcomeBot, 2000);
        }
    }
});
</script>
