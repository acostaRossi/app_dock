@extends('layouts.app')

{{-- Customize layout sections --}}

@section('subtitle', 'Welcome')
@section('content_header_title', 'Home')
@section('content_header_subtitle', 'Welcome')

{{-- Content body: main page content --}}

@section('content_body')
    <p>Pill dispenser</p>

    <form id="messageForm">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <input type="text" id="message" placeholder="Scrivi qualcosa..." required>
        <button type="submit">Invia</button>
    </form>

@stop

{{-- Push extra CSS --}}

@push('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@endpush

{{-- Push extra scripts --}}

@push('js')
	@vite(['resources/js/app.js'])
    <script>

	$(document).ready(function() {

        console.log("**** Pill Dispenser ****");

        document.getElementById('messageForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const message = document.getElementById('message').value;
            const status = document.getElementById('status');

            try {
                const response = await fetch('/send-message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();

                if(data.ok) {
                    toastr.success("Messaggio inviato correttamente");
                } else {
                    toastr.error("Errore");
                }

            } catch (error) {
                console.error(error);
                status.innerText = '❌ Errore invio';
            }
        });


        Echo.channel('esp32')
	    .listen('MqttMessageReceived', (data) => {

            console.log("Message");
            const message = JSON.parse(data.message);
            console.log(message);

            console.log("Topic");
            console.log(data.topic);

            let s = data.topic;
            s += "</br>";
            if(message.type === 'button_pressed') {
                s += "E' stato premuto il pulsante del device: ";
                s += message.device;
            }

            toastr.success(s);
	    });
    });
	</script>
@endpush
