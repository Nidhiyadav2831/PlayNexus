<div class="flex flex-col items-center gap-6 w-full" data-game-id="{{ $game->id }}">
    <div class="flex gap-10">
        <div class="text-center"><div class="text-xs text-gray-500 uppercase tracking-widest mb-1">Moves</div><div id="m-moves" class="font-gaming text-3xl font-black text-pink-400">0</div></div>
        <div class="text-center"><div class="text-xs text-gray-500 uppercase tracking-widest mb-1">Pairs</div><div id="m-pairs" class="font-gaming text-3xl font-black text-purple-400">0/8</div></div>
        <div class="text-center"><div class="text-xs text-gray-500 uppercase tracking-widest mb-1">Time</div><div id="m-time" class="font-gaming text-3xl font-black text-cyan-400">0s</div></div>
    </div>
    <div id="m-board" class="grid grid-cols-4 gap-3"></div>
    <div id="m-results" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-slate-950/95 border border-slate-700 rounded-3xl p-6 shadow-2xl shadow-fuchsia-500/20 text-center">
            <div id="m-trophy" class="text-7xl mb-4">🏆</div>
            <h2 id="m-result-title" class="font-gaming text-3xl font-black text-white mb-2">Great job!</h2>
            <p id="m-result-sub" class="text-gray-400 mb-6">You matched all the cards.</p>
            <div class="grid grid-cols-3 gap-4 text-left mb-6">
                <div class="rounded-2xl bg-slate-900/80 p-4">
                    <div class="text-2xl font-black text-pink-400" id="m-final-moves">0</div>
                    <div class="text-xs uppercase text-gray-500 mt-1">Moves</div>
                </div>
                <div class="rounded-2xl bg-slate-900/80 p-4">
                    <div class="text-2xl font-black text-purple-400" id="m-final-time">0s</div>
                    <div class="text-xs uppercase text-gray-500 mt-1">Time</div>
                </div>
                <div class="rounded-2xl bg-slate-900/80 p-4">
                    <div class="text-2xl font-black text-cyan-400" id="m-final-score">0</div>
                    <div class="text-xs uppercase text-gray-500 mt-1">Score</div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button onclick="closeMemResults(); memInit();"
                        class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white px-5 py-3 rounded-2xl font-bold transition-all hover:-translate-y-0.5">
                    Play Again
                </button>
                <button onclick="closeMemResults();"
                        class="w-full border border-slate-700 text-gray-200 px-5 py-3 rounded-2xl font-bold hover:bg-slate-800 transition-all">
                    Close
                </button>
            </div>
        </div>
    </div>
    <button onclick="memInit()" class="bg-gradient-to-r from-pink-600 to-purple-600 text-white px-8 py-3 rounded-xl font-bold text-sm hover:-translate-y-0.5 transition-all">🔄 New Game</button>
</div>
<script>
const EMOJIS=['🎮','🏆','⚡','🎯','💎','🔥','🚀','⭐'];
let flipped=[],matched=[],moves=0,pairs=0,timer,seconds=0,cards;
function memInit(){
    clearInterval(timer);flipped=[];matched=[];moves=0;pairs=0;seconds=0;
    ['m-moves','m-pairs','m-time'].forEach((id,i)=>document.getElementById(id).textContent=i===1?'0/8':i===2?'0s':'0');
    cards=[...EMOJIS,...EMOJIS].sort(()=>Math.random()-0.5);
    const board=document.getElementById('m-board');board.innerHTML='';
    cards.forEach((e,i)=>{
        const c=document.createElement('button');
        c.className='mem-card w-16 h-16 md:w-20 md:h-20 bg-gray-800 border-2 border-gray-700/50 rounded-2xl text-3xl flex items-center justify-center transition-all duration-300';
        c.dataset.index=i;c.dataset.emoji=e;c.textContent='?';c.style.color='#374151';
        c.onclick=()=>memFlip(c,i);board.appendChild(c);
    });
    timer=setInterval(()=>{seconds++;document.getElementById('m-time').textContent=seconds+'s';},1000);
}
function memFlip(card,i){
    if(flipped.length===2||matched.includes(i)||flipped.includes(i))return;
    card.textContent=card.dataset.emoji;card.style.color='';
    card.classList.add('bg-pink-900/40','border-pink-500/50','scale-105');
    flipped.push(i);
    if(flipped.length===2){
        moves++;document.getElementById('m-moves').textContent=moves;
        const[a,b]=flipped,ca=document.querySelector(`[data-index="${a}"]`),cb=document.querySelector(`[data-index="${b}"]`);
        if(cards[a]===cards[b]){
            matched.push(a,b);pairs++;document.getElementById('m-pairs').textContent=`${pairs}/8`;flipped=[];
            [ca,cb].forEach(c=>{c.classList.replace('bg-pink-900/40','bg-green-900/40');c.classList.replace('border-pink-500/50','border-green-500/50');});
            if(pairs===8){
                clearInterval(timer);
                const sc=Math.max(0,200-moves*5-seconds);
                @auth fetch('/scores',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({game_id:{{ $game->id }},score:sc,result:'win'})}); @endauth
                setTimeout(()=>showMemResults(moves, seconds, sc),300);
            }
        } else {
            setTimeout(()=>{
                [ca,cb].forEach(c=>{c.textContent='?';c.style.color='#374151';c.className='mem-card w-16 h-16 md:w-20 md:h-20 bg-gray-800 border-2 border-gray-700/50 rounded-2xl text-3xl flex items-center justify-center transition-all duration-300';});
                flipped=[];
            },900);
        }
    }
}
function showMemResults(moves, seconds, score) {
    document.getElementById('m-final-moves').textContent = moves;
    document.getElementById('m-final-time').textContent = seconds + 's';
    document.getElementById('m-final-score').textContent = score;
    const title = score >= 150 ? 'Unstoppable!' : score >= 100 ? 'Amazing!' : 'Well done!';
    const subtitle = score >= 150 ? 'You matched every card lightning fast.' : score >= 100 ? 'You completed the game with great speed.' : 'Nice work — keep practicing for a higher score.';
    const trophy = score >= 150 ? '🏆' : score >= 100 ? '🥇' : '🎉';
    document.getElementById('m-trophy').textContent = trophy;
    document.getElementById('m-result-title').textContent = title;
    document.getElementById('m-result-sub').textContent = subtitle;
    document.getElementById('m-results').classList.remove('hidden');
}
function closeMemResults() {
    document.getElementById('m-results').classList.add('hidden');
}
memInit();
</script>