<script lang="ts">
	import './layout.css';  // import css ถ้ามี
	import favicon from '$lib/assets/favicon.svg';
	import MainMenu from '$lib/components/main-menu.svelte'

	let { children } = $props(); // รับ Snippet `children` มาจาก $props()
	let brand = $state("🤘🏻"); // สร้าง state สำหรับ brand
</script>

<svelte:head><link rel="icon" href={favicon} /></svelte:head>

<MainMenu brand={brand}></MainMenu>

<main class="m-4">
    {@render children()}  <!-- แสดงผล children()  -->
</main>

<!-- <footer>
    Copyright 2026
</footer> -->