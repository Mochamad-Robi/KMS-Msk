{{--
    Forum Obrolan - tombol bulat melayang + panel percakapan.

    Dipasang di layouts/app.blade.php, jadi muncul di semua halaman
    yang sudah login. Semua ukuran dan warna ditulis manual, TIDAK
    memakai kelas Tailwind, supaya tidak bergantung pada hasil
    npm run build.
--}}

<style>
/* ---------- tombol bulat ---------- */
.cw-fab{
    position:fixed; right:20px; bottom:24px; z-index:50;
    width:56px; height:56px; border:0; border-radius:50%;
    background:#7f0d0d; color:#ffffff; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    box-shadow:0 6px 20px rgba(127,13,13,.35);
    transition:transform .15s ease, box-shadow .15s ease;
}
.cw-fab:hover{ transform:scale(1.06); box-shadow:0 8px 26px rgba(127,13,13,.45); }
.cw-fab:active{ transform:scale(.96); }
.cw-fab svg{ width:26px; height:26px; }
.cw-fab .cw-ico-close{ display:none; }
.cw-fab.open .cw-ico-chat{ display:none; }
.cw-fab.open .cw-ico-close{ display:block; }

/* Di ponsel tombol naik supaya tidak menabrak menu bawah */
@media (max-width:767px){
    .cw-fab{ right:14px; bottom:100px; width:52px; height:52px; }
    .cw-fab svg{ width:24px; height:24px; }
}

.cw-badge[hidden]{ display:none; }
.cw-badge{
    position:absolute; top:-3px; right:-3px;
    min-width:20px; height:20px; padding:0 5px;
    border-radius:999px; border:2px solid #ffffff;
    background:#DC2626; color:#ffffff;
    font-size:11px; font-weight:700; line-height:1;
    display:flex; align-items:center; justify-content:center;
}
html.dark .cw-badge{ border-color:#111827; }

/* ---------- panel ---------- */
.cw-panel{
    position:fixed; right:20px; bottom:92px; z-index:49;
    width:360px; height:520px; max-height:calc(100vh - 140px);
    display:flex; flex-direction:column; overflow:hidden;
    background:#ffffff; border:1px solid #E5E7EB; border-radius:16px;
    box-shadow:0 16px 48px rgba(0,0,0,.22);
    opacity:0; transform:translateY(14px) scale(.97); pointer-events:none;
    transition:opacity .18s ease, transform .18s ease;
}
.cw-panel.open{ opacity:1; transform:none; pointer-events:auto; }
html.dark .cw-panel{ background:#111827; border-color:#374151; }

@media (max-width:767px){
    .cw-panel{
        right:10px; left:10px; width:auto;
        bottom:162px; top:76px; height:auto; max-height:none;
        border-radius:14px;
    }
}

/* ---------- kepala panel ---------- */
.cw-head{
    flex:0 0 auto; display:flex; align-items:center; gap:9px;
    padding:12px 14px; background:#7f0d0d; color:#ffffff;
}
.cw-dot{
    width:8px; height:8px; border-radius:50%; background:#4ADE80;
    box-shadow:0 0 0 3px rgba(74,222,128,.25); flex:0 0 auto;
}
.cw-h1{ margin:0; font-size:14px; font-weight:700; line-height:1.2; }
.cw-h2{ margin:1px 0 0; font-size:11px; opacity:.85; line-height:1.2; }
.cw-close{
    margin-left:auto; border:0; background:none; color:#ffffff;
    cursor:pointer; padding:4px; display:flex; border-radius:6px;
}
.cw-close:hover{ background:rgba(255,255,255,.15); }
.cw-close svg{ width:18px; height:18px; }

/* ---------- isi ---------- */
.cw-body{
    flex:1 1 auto; overflow-y:auto; padding:12px 12px 6px;
    background:#F9FAFB; -webkit-overflow-scrolling:touch;
}
html.dark .cw-body{ background:#0B1220; }

.cw-day{ text-align:center; margin:10px 0 12px; }
.cw-day span{
    display:inline-block; font-size:10px; color:#6B7280;
    background:#E5E7EB; padding:3px 9px; border-radius:999px;
}
html.dark .cw-day span{ background:#1F2937; color:#9CA3AF; }

.cw-row{ display:flex; gap:7px; margin-bottom:9px; align-items:flex-end; }
.cw-row.mine{ flex-direction:row-reverse; }

.cw-av{ width:26px; height:26px; border-radius:50%; flex:0 0 auto; object-fit:cover; }
.cw-av-i{
    width:26px; height:26px; border-radius:50%; flex:0 0 auto;
    display:flex; align-items:center; justify-content:center;
    background:#7f0d0d; color:#ffffff; font-size:10px; font-weight:700;
}

.cw-col{ max-width:76%; display:flex; flex-direction:column; min-width:0; }
.cw-row.mine .cw-col{ align-items:flex-end; }

.cw-name{ margin:0 0 2px 3px; font-size:10px; font-weight:600; color:#6B7280; }
html.dark .cw-name{ color:#9CA3AF; }

.cw-bub{
    background:#ffffff; border:1px solid #E5E7EB;
    border-radius:16px; border-bottom-left-radius:5px;
    padding:7px 11px; font-size:13px; line-height:1.45; color:#1F2937;
    white-space:pre-wrap; overflow-wrap:anywhere;
}
html.dark .cw-bub{ background:#1F2937; border-color:#374151; color:#E5E7EB; }
.cw-row.mine .cw-bub{
    background:#7f0d0d; border-color:#7f0d0d; color:#ffffff;
    border-bottom-left-radius:16px; border-bottom-right-radius:5px;
}

.cw-meta{ display:flex; align-items:center; gap:7px; margin-top:2px; padding:0 3px; }
.cw-time{ font-size:9px; color:#9CA3AF; }
.cw-del{
    border:0; background:none; padding:0; font-family:inherit;
    font-size:9px; color:#9CA3AF; cursor:pointer; text-decoration:underline;
}
.cw-del:hover{ color:#DC2626; }

.cw-empty{ text-align:center; color:#9CA3AF; font-size:12px; padding:26px 10px; }

.cw-jump{
    position:absolute; left:50%; transform:translateX(-50%); bottom:66px; z-index:3;
    border:0; background:#7f0d0d; color:#ffffff; font-family:inherit;
    font-size:11px; font-weight:600; padding:6px 12px; border-radius:999px;
    cursor:pointer; box-shadow:0 4px 12px rgba(0,0,0,.2);
}

.cw-note{
    flex:0 0 auto; margin:0; padding:7px 12px 0;
    font-size:11px; color:#DC2626; line-height:1.3;
}

/* ---------- kaki panel ---------- */
.cw-foot{
    flex:0 0 auto; display:flex; align-items:flex-end; gap:7px;
    padding:9px 10px; border-top:1px solid #E5E7EB; background:#ffffff;
}
html.dark .cw-foot{ border-top-color:#374151; background:#111827; }

.cw-input{
    flex:1 1 auto; resize:none; max-height:96px; overflow-y:auto;
    border:1px solid #D1D5DB; border-radius:999px; padding:8px 13px;
    font-size:13px; line-height:1.4; font-family:inherit;
    color:#1F2937; background:#ffffff; outline:none;
}
.cw-input:focus{ border-color:#7f0d0d; box-shadow:0 0 0 3px rgba(127,13,13,.12); }
html.dark .cw-input{ background:#1F2937; border-color:#374151; color:#F3F4F6; }

.cw-send{
    flex:0 0 auto; width:36px; height:36px; border:0; border-radius:50%;
    background:#7f0d0d; color:#ffffff; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
}
.cw-send:disabled{ opacity:.5; cursor:default; }
.cw-send svg{ width:16px; height:16px; }
</style>

<button type="button" class="cw-fab" id="cwFab" aria-label="Buka Forum Obrolan">
    <svg class="cw-ico-chat" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.8L3 20l1.2-3.6A7.9 7.9 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <svg class="cw-ico-close" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
    </svg>
    <span class="cw-badge" id="cwBadge" hidden>0</span>
</button>

<div class="cw-panel" id="cwPanel" role="dialog" aria-label="Forum Obrolan">

    <div class="cw-head">
        <span class="cw-dot"></span>
        <div>
            <p class="cw-h1">Forum Obrolan</p>
            <p class="cw-h2"><span id="cwOnline">0</span> orang sedang aktif</p>
        </div>
        <button type="button" class="cw-close" id="cwClose" aria-label="Tutup">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div class="cw-body" id="cwBody">
        <div class="cw-empty" id="cwEmpty">Memuat percakapan...</div>
    </div>

    <button type="button" class="cw-jump" id="cwJump" hidden>Pesan baru &darr;</button>

    <p class="cw-note" id="cwNote" hidden></p>

    <form class="cw-foot" id="cwForm" data-no-loader>
        <textarea id="cwInput" class="cw-input" rows="1" maxlength="2000"
                  placeholder="Tulis pesan..." autocomplete="off"></textarea>
        <button type="submit" class="cw-send" id="cwSend" aria-label="Kirim pesan">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
        </button>
    </form>

</div>

<script>
(function () {
    'use strict';

    var CSRF      = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var URL_FETCH = @json(route('chat.fetch'));
    var URL_STORE = @json(route('chat.store'));
    var URL_DEL   = @json(route('chat.destroy', ['message' => '__ID__']));

    var fab    = document.getElementById('cwFab');
    var panel  = document.getElementById('cwPanel');
    var closeB = document.getElementById('cwClose');
    var bodyEl = document.getElementById('cwBody');
    var empty  = document.getElementById('cwEmpty');
    var form   = document.getElementById('cwForm');
    var input  = document.getElementById('cwInput');
    var send   = document.getElementById('cwSend');
    var note   = document.getElementById('cwNote');
    var jump   = document.getElementById('cwJump');
    var online = document.getElementById('cwOnline');
    var badge  = document.getElementById('cwBadge');

    var lastId   = 0;
    var lastDay  = null;
    var failures = 0;
    var unread   = 0;
    var isOpen   = false;
    var started  = false;
    var timer    = null;

    // ---------- tampilan ----------

    function setNote(text) {
        if (!text) { note.hidden = true; note.textContent = ''; return; }
        note.textContent = text;
        note.hidden = false;
    }

    function setBadge(n) {
        unread = n;
        if (n > 0) { badge.textContent = (n > 99 ? '99+' : n); badge.hidden = false; }
        else { badge.hidden = true; }
    }

    function nearBottom() {
        return (bodyEl.scrollHeight - bodyEl.scrollTop - bodyEl.clientHeight) < 70;
    }

    function toBottom() {
        bodyEl.scrollTop = bodyEl.scrollHeight;
        jump.hidden = true;
    }

    function dayEl(label) {
        var d = document.createElement('div');
        d.className = 'cw-day';
        var s = document.createElement('span');
        s.textContent = label;
        d.appendChild(s);
        return d;
    }

    function avatarEl(m) {
        if (m.avatar) {
            var img = document.createElement('img');
            img.className = 'cw-av';
            img.src = m.avatar;
            img.alt = '';
            return img;
        }
        var i = document.createElement('div');
        i.className = 'cw-av-i';
        i.textContent = m.initials;
        return i;
    }

    function rowEl(m) {
        var row = document.createElement('div');
        row.className = 'cw-row' + (m.mine ? ' mine' : '');

        row.appendChild(avatarEl(m));

        var col = document.createElement('div');
        col.className = 'cw-col';

        if (!m.mine) {
            var nm = document.createElement('p');
            nm.className = 'cw-name';
            nm.textContent = m.name;
            col.appendChild(nm);
        }

        var bub = document.createElement('div');
        bub.className = 'cw-bub';
        bub.textContent = m.body;   // teks, bukan HTML
        col.appendChild(bub);

        var meta = document.createElement('div');
        meta.className = 'cw-meta';

        var tm = document.createElement('span');
        tm.className = 'cw-time';
        tm.textContent = m.time;
        meta.appendChild(tm);

        if (m.can_delete) {
            var del = document.createElement('button');
            del.type = 'button';
            del.className = 'cw-del';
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
        var fresh = 0;

        if (empty && empty.parentNode) { empty.parentNode.removeChild(empty); empty = null; }

        for (var i = 0; i < list.length; i++) {
            var m = list[i];
            if (m.date_key !== lastDay) {
                bodyEl.appendChild(dayEl(m.date));
                lastDay = m.date_key;
            }
            bodyEl.appendChild(rowEl(m));
            if (m.id > lastId) lastId = m.id;
            if (!m.mine) fresh++;
        }

        if (isOpen) {
            if (stick) { toBottom(); } else { jump.hidden = false; }
        } else if (fresh) {
            setBadge(unread + fresh);
        }
    }

    // ---------- komunikasi ----------

    function poll() {
        var url = URL_FETCH + (lastId ? ('?after=' + lastId) : '');

        return fetch(url, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) {
            if (r.status === 419 || r.status === 401) { stop(); return null; }
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).then(function (d) {
            if (!d) return;
            online.textContent = d.online;
            append(d.messages);
            if (failures) { failures = 0; setNote(''); }
        }).catch(function () {
            failures++;
            if (failures === 3 && isOpen) setNote('Koneksi terputus. Mencoba menyambung kembali...');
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
            if (!res.ok) { setNote(res.data.message || 'Pesan gagal dikirim.'); return; }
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
        if (document.visibilityState !== 'visible') return 30000;
        var base = isOpen ? 4000 : 15000;
        return Math.min(base * Math.pow(2, Math.min(failures, 3)), 60000);
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(function () { poll().then(schedule); }, delay());
    }

    function stop() { clearTimeout(timer); }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') { poll().then(schedule); }
        else { schedule(); }
    });

    // ---------- buka / tutup ----------

    function open() {
        isOpen = true;
        panel.classList.add('open');
        fab.classList.add('open');
        fab.setAttribute('aria-label', 'Tutup Forum Obrolan');
        setBadge(0);

        if (!started) {
            started = true;
            poll().then(function () {
                if (empty) empty.textContent = 'Belum ada pesan. Mulai sapa yang lain.';
                toBottom();
                schedule();
            });
        } else {
            toBottom();
            poll().then(schedule);
        }

        if (window.innerWidth >= 768) input.focus();
    }

    function close() {
        isOpen = false;
        panel.classList.remove('open');
        fab.classList.remove('open');
        fab.setAttribute('aria-label', 'Buka Forum Obrolan');
        schedule();
    }

    fab.addEventListener('click', function () { isOpen ? close() : open(); });
    closeB.addEventListener('click', close);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen) close();
    });

    // ---------- input ----------

    function grow() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 96) + 'px';
    }

    input.addEventListener('input', grow);

    input.addEventListener('keydown', function (e) {
        // Enter mengirim hanya di layar lebar; di ponsel Enter untuk baris baru.
        if (e.key === 'Enter' && !e.shiftKey && window.innerWidth >= 768) {
            e.preventDefault();
            if (typeof form.requestSubmit === 'function') form.requestSubmit();
            else form.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    });

    jump.addEventListener('click', toBottom);

    // ---------- mulai ----------
    // Panel tertutup pun tetap mengecek pesan baru, tapi lambat (15 detik),
    // supaya lencana jumlah pesan tetap hidup tanpa membebani server.

    poll().then(function () {
        setBadge(0);          // pesan lama bukan pesan belum dibaca
        schedule();
    });

})();
</script>