// Tự ẩn thông báo thành công sau 4 giây
document.querySelectorAll(".alert-success").forEach(function (el) {
    setTimeout(function () { el.style.display = "none"; }, 4000);
});
