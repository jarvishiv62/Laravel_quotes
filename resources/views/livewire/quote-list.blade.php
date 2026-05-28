<div class="container">
    <h1>Quotes List</h1>
   <div wire:poll.5000ms>
    
        @foreach($quotes as $quote)
            <div style =border: 1px solid black; padding: 10px; margin-bottom: 10px>
                <p>"{{ $quote->quote }}"</p>
            <strong>- {{ $quote->author }}</strong>
            </div>
        @endforeach
        </div>
</div>