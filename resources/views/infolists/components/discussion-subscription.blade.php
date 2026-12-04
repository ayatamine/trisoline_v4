@if ($discussion && config('broadcasting.default') === 'pusher' && config('broadcasting.connections.pusher.key'))
    @assets
        <script src="https://js.pusher.com/8.2.0/pusher.min.js" defer></script>
    @endassets

    <div
        x-data="{
            pusher: null,
            init() {
                if (!window.Pusher) return;

                this.pusher = new window.Pusher(@js(config('broadcasting.connections.pusher.key')), {
                    cluster: @js(config('broadcasting.connections.pusher.options.cluster')),
                    channelAuthorization: {
                        endpoint: @js(url('/broadcasting/auth')),
                        headers: { 'X-CSRF-TOKEN': @js(csrf_token()) },
                    },
                });

                this.pusher.subscribe(@js('private-messages.' . $discussion->id))
                    .bind('message.sent', () => this.$wire.$refresh());
            },
            destroy() {
                this.pusher?.disconnect();
            },
        }"
    ></div>
@endif
