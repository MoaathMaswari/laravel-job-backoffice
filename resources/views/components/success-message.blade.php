@if (session('success'))
<div class="bg-green-300 text-white font-semibold absolute mx-auto top-15 left-0 right-32 text-center rounded-xl max-w-3xl px-5 py-2"
    x-data='{show: true}' x-show='show'
    x-transition:leave='transition ease-in duration-1000'
    x-transition:leave-start='opacity-100'
    x-transition:leave-end='opacity-0'
    x-init='setTimeout(() => show = false, 3000)'
>
   {{ session('success') }}
</div>
@endif
