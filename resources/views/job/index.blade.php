<div>
    <!-- Well begun is half done. - Aristotle -->
    <h1>
        Welcome to Jobs Page Rabea

        @foreach ($jobs as $job)
        <div>
            <h2>{{ $job['title'] }}</h2>
            <p>{{ $job['description'] }}</p>
        </div>

        @endforeach
    </h1>
</div>