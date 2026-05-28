<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Quotes</title>
	<style>
		body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; padding: 2rem; }
		.container { max-width: 800px; margin: 0 auto; }
	</style>
	@livewireStyles
</head>
<body>
	<div class="container">
		<h1 style="margin-bottom:1rem">Quotes App</h1>

		@if(isset($quotes) && count($quotes) > 0)
			{{-- Quotes loop removed to prevent duplicates --}}
		@else
			<p>Added  quotes add some more .</p>
		@endif
		<livewire:quote-list />
	</div>
	@livewireScripts

	</div>
</body>
</html>