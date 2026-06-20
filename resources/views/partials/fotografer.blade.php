<section id="fotografer"
class="container mx-auto py-24 px-6 border-t border-cream-300">


<h3 class="text-center text-4xl font-black text-cream-800 mb-12">
Tim Fotografer ── .✦
</h3>


<div class="grid md:grid-cols-4 gap-8">


@forelse($daftarfotografer as $ft)


<div class="bg-cream-100 rounded-2xl p-6 text-center border border-cream-200 hover:shadow-lg transition">


<div class="w-24 h-24 mx-auto rounded-full 
bg-gradient-to-br from-cream-400 to-cream-600 flex items-center justify-center
text-3xl font-bold text-white">


{{ strtoupper(substr($ft->nama_fotografer,0,1)) }}


</div>


<h4 class="mt-4 font-bold text-cream-800">
{{ $ft->nama_fotografer }}
</h4>


<p class="text-cream-600 text-sm font-medium">
{{ $ft->spesialisasi }}
</p>


</div>


@empty

<p class="text-cream-600">
Belum ada fotografer.
</p>


@endforelse


</div>


</section>
