<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>🔬 Reaksi Kimia</title>

<style>
/* ====== BACKGROUND NEON WARNA-WARNI ====== */
body {
    background: linear-gradient(270deg, #ff0057, #00f2ff, #39ff14, #f7ff00, #8a2be2);
    background-size: 1000% 1000%;
    animation: neonBG 20s ease infinite;
    color: #fff;
    font-family: Arial, sans-serif;
    text-align: center;
}
@keyframes neonBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ====== JUDUL NEON JELAS ====== */
h1.neon {
    font-size: 48px;
    font-weight: bold;
    color: #00f2ff;
    text-shadow:
        0 0 5px #00f2ff,
        0 0 10px #00f2ff,
        0 0 20px #39ff14,
        0 0 30px #ff0057;
    animation: neonPulse 2s ease-in-out infinite alternate;
}
@keyframes neonPulse {
    0% {
        text-shadow:
            0 0 5px #00f2ff,
            0 0 10px #00f2ff,
            0 0 20px #39ff14,
            0 0 30px #ff0057;
    }
    50% {
        text-shadow:
            0 0 8px #00f2ff,
            0 0 15px #00f2ff,
            0 0 25px #39ff14,
            0 0 40px #ff0057;
    }
    100% {
        text-shadow:
            0 0 5px #00f2ff,
            0 0 10px #00f2ff,
            0 0 20px #39ff14,
            0 0 30px #ff0057;
    }
}

/* ====== WRAPPER FORM ====== */
.form-wrapper {
    position: relative;
    width: 300px;
    margin: 50px auto;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.4s ease;
}
.form-wrapper:hover {
    width: 400px;
    cursor: default;
}
.form-wrapper::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 20px;
    background: linear-gradient(60deg, #00f2ff, #ff0057, #39ff14, #f7ff00, #8a2be2, #00f2ff);
    background-size: 400% 400%;
    animation: glowMove 3s linear infinite;
    z-index: -2;
}
.form-wrapper::after {
    content: "";
    position: absolute;
    inset: 4px;
    background: #1c1c1c;
    border-radius: 15px;
    border: 8px solid #25252b;
    z-index: -1;
}
@keyframes glowMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ====== TEKS AWAL ====== */
.form-title {
    padding: 20px;
    font-size: 18px;
    font-weight: bold;
    color: #00f2ff;
}

/* ====== FORM SEBENARNYA ====== */
form {
    padding: 20px;
    display: none;
    text-align: left;
}
.form-wrapper:hover form {
    display: block;
}
label {
    display: block;
    margin: 8px 0 5px;
    font-weight: bold;
}
select, button {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    margin-bottom: 12px;
}
button {
    background: #00f2ff;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #ff0057;
    color: #fff;
}

/* Tabel hasil */
table {
    width: 90%;
    margin: 25px auto;
    border-collapse: collapse;
    background: #1c1c1c;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,242,255,0.3);
}
th, td {
    padding: 12px;
    border: 1px solid #333;
    text-align: center;
}
th {
    background: #2d2d39;
    color: #00f2ff;
}
.foto-wrapper {
    text-align: center;
    margin-top: 30px;
}
.neon-foto {
    max-width: 400px;
    margin: 15px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,242,255,0.4);
    transition: 0.5s;
    animation: neonGlow 2s ease-in-out infinite alternate;
}
@keyframes neonGlow {
    0% {
        box-shadow: 0 0 10px #00f2ff, 0 0 20px #00f2ff, 0 0 30px #39ff14, 0 0 40px #ff0057;
    }
    50% {
        box-shadow: 0 0 15px #00f2ff, 0 0 25px #00f2ff, 0 0 35px #39ff14, 0 0 50px #ff0057;
    }
    100% {
        box-shadow: 0 0 10px #00f2ff, 0 0 20px #00f2ff, 0 0 30px #39ff14, 0 0 40px #ff0057;
    }
}

/* Efek fade in */
.fade-in {
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
}
</style>
</head>
<body>

<h1 class="neon">🔬 Reaksi Kimia</h1>

<div class="form-wrapper">
    <div class="form-title">Gabungkan Unsur</div>
    <form method="post" action="{{ url('/reaksi') }}">
        @csrf
        <label for="unsur1">Pilih Unsur 1:</label>
        <select name="unsur1" id="unsur1" required>
            <option value="">-- pilih unsur --</option>
            @foreach($unsurs as $u)
                <option value="{{ $u->id_unsur }}">{{ $u->nama_unsur }} ({{ $u->simbol }})</option>
            @endforeach
        </select>

        <label for="unsur2">Pilih Unsur 2:</label>
        <select name="unsur2" id="unsur2" required>
            <option value="">-- pilih unsur --</option>
            @foreach($unsurs as $u)
                <option value="{{ $u->id_unsur }}">{{ $u->nama_unsur }} ({{ $u->simbol }})</option>
            @endforeach
        </select>

        <button type="submit">Gabungkan</button>
    </form>
</div>

@if($hasil && $hasil->count() > 0)
    <h2 id="hasil-senyawa" class="fade-in">Hasil Senyawa</h2>
    <table id="tabel-hasil" class="fade-in">
        <tr>
            <th>Nama Senyawa</th>
            <th>Rumus Kimia</th>
            <th>Jumlah Atom</th>
            <th>Wujud</th>
            <th>Warna</th>
            <th>Sifat Kimia</th>
        </tr>
        @foreach($hasil as $s)
        <tr>
            <td>{{ $s->nama_senyawa }}</td>
            <td>{{ $s->rumus_kimia }}</td>
            <td>{{ $s->jumlah_atom }}</td>
            <td>{{ $s->wujud }}</td>
            <td>{{ $s->warna }}</td>
            <td>{{ $s->sifat_kimia }}</td>
        </tr>
        @endforeach
    </table>

    @if(!empty($fotos))
        <div class="foto-wrapper">
            @foreach($fotos as $foto)
                <img src="{{ asset('uploads/'.$foto) }}" class="neon-foto">
            @endforeach
        </div>
    @endif
@endif

<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    window.addEventListener('DOMContentLoaded', () => {
        const hasil = document.getElementById('tabel-hasil') || document.getElementById('hasil-senyawa');
        if (hasil) {
            void hasil.offsetWidth;
            hasil.style.opacity = 1;
        }
    });
</script>

</body>
</html>
