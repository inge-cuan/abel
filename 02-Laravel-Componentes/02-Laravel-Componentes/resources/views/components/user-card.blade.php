@props(['name' => 'Usuario', 'email' => 'user@example.com', 'phone' => '+34 000 000 000'])

<div
  class="mt-4 p-4 rounded-sm bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-[0px_1px_2px_rgba(0,0,0,0.06)]">
  <div class="flex items-center gap-3">
    <div
      class="w-12 h-12 rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] flex items-center justify-center font-medium text-white">
      {{ strtoupper(substr($name, 0, 1)) }}</div>
    <div>
      <div class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $name }}</div>
      <div class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $email }}</div>
      <div class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $phone }}</div>
    </div>
  </div>
</div>