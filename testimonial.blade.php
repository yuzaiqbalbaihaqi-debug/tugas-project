<!-- TESTIMONIAL -->
<h2 class="section-title">Client Testimonials</h2>

<div class="container">

    <div class="card">
        <p class="name">Adam CMD</p>
        <p class="stars">★★★★★</p>

        <p>
            Outstanding work! The website exceeded our expectations.
            Professional, responsive, and delivered on time.
        </p>
    </div>

    <div class="card">
        <p class="name">Albert Wicaksono</p>
        <p class="stars">★★★★★</p>

        <p>
            A pleasure to work with! Clear communication, great ideas,
            and the final product was exactly what we needed.
        </p>
    </div>

    @foreach($testimonials as $testimonial)

    <div class="card">
        <p class="name">{{ $testimonial->name }}</p>

        <p class="stars">
            @for($i = 1; $i <= $testimonial->rating; $i++)
                ★
            @endfor

            @for($i = $testimonial->rating + 1; $i <= 5; $i++)
                ☆
            @endfor
        </p>

        <p>{{ $testimonial->review }}</p>
    </div>

    @endforeach

</div>


<div class="card">

    <h3 style="text-align:center;">Add Your Review</h3>

    @if(session('success_testimonial'))
        <p style="color: lightgreen; text-align:center;">
            {{ session('success_testimonial') }}
        </p>
    @endif

    <form class="testimonial-form" action="{{ route('testimonial.store') }}" method="POST">

        @csrf

        <label>Name</label>
        <input type="text" name="name" placeholder="Your Name" required>

        <label>Review</label>
        <textarea name="review" rows="4" placeholder="Write your review..." required></textarea>

        <label>Rating</label>
        <select name="rating" required>
            <option value="">Choose Rating</option>
            <option value="5">★★★★★</option>
            <option value="4">★★★★☆</option>
            <option value="3">★★★☆☆</option>
            <option value="2">★★☆☆☆</option>
            <option value="1">★☆☆☆☆</option>
        </select>

        <br><br>

        <button type="submit">Submit Review</button>

    </form>

</div>