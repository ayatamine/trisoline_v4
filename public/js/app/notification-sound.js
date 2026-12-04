function playNotificationSound() {
    const audio = new Audio("{{asset('notification.wav')}}");
    audio.play();
}
