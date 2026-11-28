@extends('layouts.app')

@section('title', 'Forum Obrolan')
@section('breadcrumb', 'Ruang obrolan untuk semua karyawan')

@section('content')

{{--
    Semua ukuran dan warna ditulis manual di sini, TIDAK memakai kelas
    Tailwind. Alasannya: kelas Tailwind yang belum pernah dipakai di
    proyek ini tidak ikut terbangun di public/build, jadi kalau dipakai
    di sini tampilannya akan jatuh ke bawaan browser sampai seseorang
    menjalankan npm run build di Laragon dan upload ulang.
--}}
<style>
.chat-wrap{
    position:relative; display:flex; flex-direction:column;
    height:calc(100vh - 215px); height:calc(100dvh - 215px);
    min-height:380px; max-height:900px;
    background:#ffffff; border:1px solid #E5E7EB; border-radius:14px;
    overflow:hidden; box-shadow:0 1px 2px rgba(0,0,0,.04);
}
html.dark .chat-wrap{ background:#111827; border-color:#374151; }
@media (max-width:767px){
    .chat-wrap{ height:calc(100vh - 200px); height:calc(100dvh - 200px); min-height:320px; border-radius:12px; }
}

.chat-head{
    flex:0 0 auto; display:flex; align-items:center; gap:10px;
    padding:12px 16px; border-bottom:1px solid #E5E7EB;
}
html.dark .chat-head{ border-bottom-color:#374151; }
.chat-dot{
    width:9px; height:9px; border-radius:50%; background:#22C55E;
    box-shadow:0 0 0 3px rgba(34,197,94,.18); flex:0 0 auto;
}
.chat-h1{ margin:0; font-size:15px; font-weight:700; color:#1F2937; line-height:1.2; }
.chat-h2{ margin:2px 0 0; font-size:12px; color:#6B7280; line-height:1.2; }
html.dark .chat-h1{ color:#F3F4F6; }
html.dark .chat-h2{ color:#9CA3AF; }

.chat-body{
    flex:1 1 auto; overflow-y:auto; padding:14px 14px 8px;
    background:#F9FAFB; -webkit-overflow-scrolling:touch;
}
html.dark .chat-body{ background:#0B1220; }

.chat-day{ text-align:center; margin:12px 0 14px; }
.chat-day span{
    display:inline-block; font-size:11px; color:#6B7280;
    background:#E5E7EB; padding:3px 10px; border-radius:999px;
}
html.dark .chat-day span{ background:#1F2937; color:#9CA3AF; }

.chat-row{ display:flex; gap:8px; margin-bottom:10px; align-items:flex-end; }
.chat-row.mine{ flex-direction:row-reverse; }

.chat-av{ width:30px; height:30px; border-radius:50%; flex:0 0 auto; object-fit:cover; }
.chat-av-i{
    width:30px; height:30px; border-radius:50%; flex:0 0 auto;
    display:flex; align-items:center; justify-content:center;
    background:#7f0d0d; color:#ffffff; font-size:11px; font-weight:700;
}

.chat-col{ max-width:78%; display:flex; flex-direction:column; min-width:0; }
.chat-row.mine .chat-col{ align-items:flex-end; }

.chat-name{ margin:0 0 3px 3px; font-size:11px; font-weight:600; color:#6B7280; }
html.dark .chat-name{ color:#9CA3AF; }

.chat-bub{
    background:#ffffff; border:1px solid #E5E7EB;
    border-radius:14px; border-bottom-left-radius:4px;
    padding:8px 11px; font-size:14px; line-height:1.45; color:#1F2937;
    white-space:pre-wrap; overflow-wrap:anywhere;
}
html.dark .chat-bub{ background:#1F2937; border-color:#374151; color:#E5E7EB; }
.chat-row.mine .chat-bub{
    background:#7f0d0d; border-color:#7f0d0d; color:#ffffff;
    border-bottom-left-radius:14px; border-bottom-right-radius:4px;
}

.chat-meta{ display:flex; align-items:center; gap:8px; margin-top:3px; padding:0 3px; }
.chat-time{ font-size:10px; color:#9CA3AF; }
.chat-del{
    border:0; background:none; padding:0; font-size:10px;
    color:#9CA3AF; cursor:pointer; text-decoration:underline; font-family:inherit;
}
.chat-del:hover{ color:#DC2626; }

.chat-empty{ text-align:center; color:#9CA3AF; font-size:13px; padding:30px 12px; }

.chat-jump{
    position:absolute; left:50%; transform:translateX(-50%); bottom:78px; z-index:5;
    border:0; background:#7f0d0d; color:#ffffff; font-size:12px; font-weight:600;
    padding:7px 14px; border-radius:999px; cursor:pointer;
    box-shadow:0 4px 12px rgba(0,0,0,.18); font-family:inherit;
}

.chat-note{
    flex:0 0 auto; margin:0; padding:8px 14px 0;
    font-size:12px; color:#DC2626; line-height:1.3;
}

.chat-foot{
    flex:0 0 auto; display:flex; align-items:flex-end; gap:8px;
    padding:10px 12px; border-top:1px solid #E5E7EB; background:#ffffff;
}
html.dark .chat-foot{ border-top-color:#374151; background:#111827; }

.chat-input{
    flex:1 1 auto; resize:none; max-height:120px; overflow-y:auto;
    border:1px solid #D1D5DB; border-radius:12px; padding:9px 12px;
    font-size:14px; line-height:1.4; font-family:inherit;
    color:#1F2937; background:#ffffff; outline:none;
}
.chat-input:focus{ border-color:#7f0d0d; box-shadow:0 0 0 3px rgba(127,13,13,.12); }
html.dark .chat-input{ background:#1F2937; border-color:#374151; color:#F3F4F6; }

.chat-send{
    flex:0 0 auto; width:40px; height:40px; border:0; border-radius:12px;
    background:#7f0d0d; color:#ffffff;
    display:flex; align-items:center; justify-content:center; cursor:pointer;
}
.chat-send:disabled{ opacity:.5; cursor:default; }
.chat-send svg{ width:18px; height:18px; }
</style>

<div class="chat-wrap">

    <div class="chat-head">
        <span class="chat-dot"></span>
        <div>
            <p class="chat-h1">Forum Obrolan</p>
            <p class="chat-h2"><span id="chatOnline">0</span> orang sedang aktif</p>
        </div>
    </div>

    <div class="chat-body" id="chatBody">
        <div class="chat-empty" id="chatEmpty">Memuat percakapan...</div>
    </div>

    <button type="button" class="chat-jump" id="chatJump" hidden>Pesan baru &darr;</button>

    <p class="chat-note" id="chatNote" hidden></p>

    <form class="chat-foot" id="chatForm">
        <textarea id="chatInput" class="chat-input" rows="1" maxlength="2000"
                  placeholder="Tulis pesan..." autocomplete="off"></textarea>
        <button type="submit" class="chat-send" id="chatSend" aria-label="Kirim pesan">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
        </button>
    </form>

</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var CSRF      = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var URL_FETCH = @json(route('chat.fetch'));
    var URL_STORE = @json(route('chat.store'));
    var URL_DEL   = @json(route('chat.destroy', ['message' => '__ID__']));

    var body   = document.getElementById('chatBody');
    var empty  = document.getElementById('chatEmpty');
    var form   = document.getElementById('chatForm');
    var input  = document.getElementById('chatInput');
    var send   = document.getElementById('chatSend');
    var note   = document.getElementById('chatNote');
    var jump   = document.getElementById('chatJump');
    var online = document.getElementById('chatOnline');

    var lastId   = 0;
    var lastDay  = null;
    var failures = 0;
    var timer    = null;

    // ---------- tampilan ----------

    function setNote(text) {
        if (!text) { note.hidden = true; note.textContent = ''; return; }
        note.textContent = text;
        note.hidden = false;
    }

    function nearBottom() {
        return (body.scrollHeight - body.scrollTop - body.clientHeight) < 80;
    }

    function toBottom() {
        body.scrollTop = body.scrollHeight;
        jump.hidden = true;
    }

    function dayEl(label) {
        var d = document.createElement('div');
        d.className = 'chat-day';
        var s = document.createElement('span');
        s.textContent = label;          // teks, bukan HTML
        d.appendChild(s);
        return d;
    }

    function avatarEl(m) {
        if (m.avatar) {
            var img = document.createElement('img');
            img.className = 'chat-av';
            img.src = m.avatar;
            img.alt = '';
            return img;
        }
        var i = document.createElement('div');
        i.className = 'chat-av-i';
        i.textContent = m.initials;
        return i;
    }

    function rowEl(m) {
        var row = document.createElement('div');
        row.className = 'chat-row' + (m.mine ? ' mine' : '');
        row.setAttribute('data-id', m.id);

        row.appendChild(avatarEl(m));

        var col = document.createElement('div');
        col.className = 'chat-col';

        if (!m.mine) {
            var nm = document.createElement('p');
            nm.className = 'chat-name';
            nm.textContent = m.name;     // teks, bukan HTML
            col.appendChild(nm);
        }

        var bub = document.createElement('div');
        bub.className = 'chat-bub';
        bub.textContent = m.body;        // teks, bukan HTML -- ini yang
        col.appendChild(bub);            // membuat isi pesan tidak bisa
                                         // berubah jadi markup.
        var meta = document.createElement('div');
        meta.className = 'chat-meta';

        var tm = document.createElement('span');
        tm.className = 'chat-time';
        tm.textContent = m.time;
        meta.appendChild(tm);

        if (m.can_delete) {
            var del = document.createElement('button');
            del.type = 'button';
            del.className = 'chat-del';
            del.textContent = 'hapus';
            del.addEventListener('click', function () { remove(m.id, row); });
            meta.appendChild(del);
        }

        col.appendChild(meta);
        row.appendChild(col);
        return row;
    }

    function append(list) {
        if (!list.length) return;

        var stick = nearBottom();

        if (empty && empty.parentNode) { empty.parentNode.removeChild(empty); empty = null; }

        for (var i = 0; i < list.length; i++) {
            var m = list[i];
            if (m.date_key !== lastDay) {
                body.appendChild(dayEl(m.date));
                lastDay = m.date_key;
            }
            body.appendChild(rowEl(m));
            if (m.id > lastId) lastId = m.id;
        }

        if (stick) { toBottom(); } else { jump.hidden = false; }
    }

    // ---------- komunikasi ----------

    function poll() {
        var url = URL_FETCH + (lastId ? ('?after=' + lastId) : '');

        return fetch(url, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) {
            if (r.status === 419 || r.status === 401) {
                setNote('Sesi Anda berakhir. Muat ulang halaman untuk melanjutkan.');
                stop();
                return null;
            }
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).then(function (d) {
            if (!d) return;
            online.textContent = d.online;
            append(d.messages);
            if (failures) { failures = 0; setNote(''); }
        }).catch(function () {
            failures++;
            if (failures === 3) setNote('Koneksi terputus. Mencoba menyambung kembali...');
        });
    }

    function remove(id, row) {
        if (!confirm('Hapus pesan ini?')) return;

        fetch(URL_DEL.replace('__ID__', id), {
            method: 'DELETE',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(function (r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            if (row && row.parentNode) row.parentNode.removeChild(row);
        }).catch(function () {
            setNote('Pesan gagal dihapus.');
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var text = input.value.trim();
        if (!text) return;

        send.disabled = true;

        fetch(URL_STORE, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ body: text })
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (d) {
                return { ok: r.ok, status: r.status, data: d };
            });
        }).then(function (res) {
            if (res.status === 419) { setNote('Sesi Anda berakhir. Muat ulang halaman.'); return; }
            if (!res.ok) {
                setNote(res.data.message || 'Pesan gagal dikirim.');
                return;
            }
            input.value = '';
            grow();
            setNote('');
            append([res.data.message]);
            toBottom();
        }).catch(function () {
            setNote('Tidak bisa terhubung ke server. Pesan belum terkirim.');
        }).then(function () {
            send.disabled = false;
            input.focus();
        });
    });

    // ---------- penjadwalan ----------

    function delay() {
        var base = (document.visibilityState === 'visible') ? 4000 : 25000;
        var back = Math.min(failures, 3);
        return Math.min(base * Math.pow(2, back), 60000);
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(function () {
            poll().then(schedule);
        }, delay());
    }

    function stop() { clearTimeout(timer); }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            poll().then(schedule);
        } else {
            schedule();
        }
    });

    // ---------- input ----------

    function grow() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
    }

    input.addEventListener('input', grow);

    input.addEventListener('keydown', function (e) {
        // Enter mengirim hanya di layar lebar. Di ponsel Enter dipakai
        // untuk baris baru, karena tombol kirim sudah ada di sebelahnya.
        if (e.key === 'Enter' && !e.shiftKey && window.innerWidth >= 768) {
            e.preventDefault();
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        }
    });

    jump.addEventListener('click', toBottom);

    // ---------- mulai ----------

    poll().then(function () {
        if (empty) { empty.textContent = 'Belum ada pesan. Mulai sapa yang lain.'; }
        toBottom();
        schedule();
    });

})();
</script>
@endpush