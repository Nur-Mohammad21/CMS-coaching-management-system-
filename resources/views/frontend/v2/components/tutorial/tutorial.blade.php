<div class="card h-100">
    <div class="text-center py-2 px-2">
      <h4 class="text-dark">{{ $tutorial->title }}</h4>
    </div>

    <iframe {!! $tutorial->video ?? "" !!} allowfullscreen style="min-height: 300px;"></iframe>
</div>
