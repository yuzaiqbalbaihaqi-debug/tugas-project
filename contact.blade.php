<div class="contact">

    <h2 class="section-title">Contact</h2>

    <div class="contact-info">
        <p>Email: pro@freelance.ac.id</p>
        <p>Phone: +62 832-1989-1015</p>
        <p>Address: Harapan Indah, Bekasi</p>
    </div>

    <h3 class="contact-subtitle">Send Message</h3>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST">

        @csrf

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Message</label>
        <textarea name="message" rows="5" required></textarea>

        <button type="submit">
            Kirim Pesan
        </button>

    </form>

</div>