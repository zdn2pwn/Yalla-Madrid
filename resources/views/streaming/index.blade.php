<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yala Madrid | Live Streaming</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-panel {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-gold { color: #E5B15A; }
        .bg-gold { background-color: #E5B15A; }
        .border-gold { border-color: #E5B15A; }
        .rm-gradient { background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); }
    </style>
</head>
<body class="rm-gradient min-h-screen text-white antialiased">
    
    <!-- Navbar -->
    <nav class="glass-panel sticky top-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center font-bold text-blue-900 shadow-[0_0_15px_rgba(229,177,90,0.5)]">RM</div>
                <h1 class="text-2xl font-bold tracking-wider">YALA <span class="text-gold">MADRID</span></h1>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-semibold text-gray-300">
                <a href="#" class="hover:text-gold transition">Matches</a>
                <a href="#" class="hover:text-gold transition">Highlights</a>
                <a href="#" class="text-gold">Live Now</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        
        <header class="text-center mb-16">
            <h2 class="text-4xl md:text-6xl font-extrabold mb-4">Watch The <span class="text-gold">Kings</span> of Europe</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">Access the latest live streams and match data. Powered by RapidAPI & ScoreBat.</p>
        </header>

        <!-- XRapid-Streaming-API-Football -->
        <section class="mb-20">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-2xl font-bold border-l-4 border-gold pl-4">Live Matches (XRapid)</h3>
                <span class="px-3 py-1 bg-green-500/20 text-green-400 text-xs font-bold rounded-full animate-pulse">LIVE DATA</span>
            </div>

            @if(empty($rapidMatches))
                <div class="glass-panel rounded-2xl p-8 text-center text-gray-400">
                    <p>No matches available from XRapid API at the moment, or check your API keys.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach(array_slice($rapidMatches, 0, 6) as $match)
                    <div class="glass-panel rounded-2xl p-6 hover:-translate-y-1 transition duration-300 group cursor-pointer">
                        <div class="flex justify-between items-center mb-6 text-xs font-bold text-gray-400">
                            <span>{{ $match['league_name'] ?? 'Football Match' }}</span>
                            <span class="text-red-400 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span> Live</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-center flex-1">
                                <img src="{{ $match['home_team_logo'] ?? 'https://via.placeholder.com/64' }}" class="w-16 h-16 mx-auto mb-2 object-contain drop-shadow-lg" alt="Home">
                                <h4 class="font-semibold text-sm">{{ $match['home_team_name'] ?? 'Home Team' }}</h4>
                            </div>
                            <div class="px-4 text-center">
                                <div class="text-2xl font-black text-gold">{{ $match['homeTeamScore'] ?? '-' }} : {{ $match['awayTeamScore'] ?? '-' }}</div>
                                <div class="text-xs text-gray-500 mt-1">VS</div>
                            </div>
                            <div class="text-center flex-1">
                                <img src="{{ $match['away_team_logo'] ?? 'https://via.placeholder.com/64' }}" class="w-16 h-16 mx-auto mb-2 object-contain drop-shadow-lg" alt="Away">
                                <h4 class="font-semibold text-sm">{{ $match['away_team_name'] ?? 'Away Team' }}</h4>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-700/50">
                            <button class="w-full py-2 bg-white/5 hover:bg-gold hover:text-black transition-colors rounded-lg font-semibold text-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                                Watch Stream
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </section>


        <!-- ScoreBat Free Feed -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-2xl font-bold border-l-4 border-gold pl-4">Highlights (ScoreBat)</h3>
                <span class="px-3 py-1 bg-blue-500/20 text-blue-400 text-xs font-bold rounded-full">VOD</span>
            </div>

            @if(empty($scorebatMatches))
                <div class="glass-panel rounded-2xl p-8 text-center text-gray-400">
                    <p>No highlights available from ScoreBat API at the moment, or check your API keys.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach(array_slice($scorebatMatches, 0, 4) as $match)
                    <div class="glass-panel rounded-2xl overflow-hidden group">
                        <div class="relative h-64 bg-gray-900 overflow-hidden">
                            <img src="{{ $match['thumbnail'] ?? 'https://via.placeholder.com/800x400' }}" class="w-full h-full object-cover opacity-60 group-hover:opacity-100 group-hover:scale-105 transition duration-500" alt="Thumbnail">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                <div class="w-16 h-16 bg-gold rounded-full flex items-center justify-center shadow-[0_0_30px_rgba(229,177,90,0.6)]">
                                    <svg class="w-8 h-8 text-black ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                                </div>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between items-end">
                                <div>
                                    <h4 class="text-lg font-bold text-white drop-shadow-md">{{ $match['title'] ?? 'Match Highlight' }}</h4>
                                    <p class="text-xs font-semibold text-gray-300">{{ $match['competition'] ?? 'Competition' }}</p>
                                </div>
                                <span class="bg-black/60 px-2 py-1 rounded text-xs backdrop-blur-sm border border-white/10">{{ date('M d, Y', strtotime($match['date'] ?? 'now')) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </section>

    </main>

    <footer class="border-t border-white/10 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-8 text-center text-gray-500 text-sm">
            <p>&copy; 2026 Yala Madrid Streaming Platform. Powered by Antigravity.</p>
        </div>
    </footer>
</body>
</html>
