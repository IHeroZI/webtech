<script lang="ts">
    import type { PageProps } from './$types';
    const { data } : PageProps = $props();
    const { artists } = data;
</script>

<div class="mx-auto max-w-5xl px-4 py-8">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">รายชื่อศิลปิน</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{artists.length} artists</p>
        </div>
        <a 
            href="/artists/create"
            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
        >
            + New Artist
        </a>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        {#each artists as artist}
            <a 
                href={`/artists/${artist.id}`}
                class="group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:shadow-md dark:border-slate-700 dark:bg-slate-800"
            >
                <!-- <div class="h-40 w-full bg-slate-100 dark:bg-slate-700">
                    {#if artist.image_path}
                        <img 
                            src={artist.image_path} 
                            alt={artist.name} 
                            class="h-full w-full object-cover" 
                        />
                    {:else}
                        <div class="flex h-full w-full items-center justify-center text-slate-300 dark:text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                    {/if}
                </div> -->

                <div class="p-4">
                    <h2 class="font-semibold text-slate-800 group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400">
                        {artist.name}
                    </h2>
                </div>
            </a>
        {/each}
    </div>
</div>