 @props(['tag','size'=>'base'])
 
 @php
   $classes="bg-white/10 hover:bg-white/25 transition-colors duration-300 rounded-xl  font-bold p-3";
   if ($size=='base') {
      $classes .=' py-1 px-5 text-sm';
  }
   elseif ($size=='small') {
    $classes .='py-1 px-3 text-2xs';
   }
   
 @endphp
 
 
 
 <a href="/tags/{{strtolower($tag->name) }}" class="{{ $classes }}">{{ $tag->name }}</a>
