<script lang="ts">
    import type { PageProps } from './$types';
    import { enhance } from '$app/forms';
    import type { SubmitFunction } from './$types';
    let { data }: PageProps = $props();
    let artist = $derived(data.artist);
    
    let isDeleting = $state(false);
    
    const handleDelete: SubmitFunction = ({ cancel }) => {
        const confirmed = confirm(`คุณแน่ใจหรือไม่ที่จะลบ "${artist.name}"?`);
        
        if (!confirmed) {
            cancel();
            return;
        }

        isDeleting = true;

        return async ({ update }) => {
            await update(); 
            isDeleting = false;
        };
    };
</script>

<div class="mx-auto max-w-3xl px-4 py-8">
    <!-- Back link -->
    <a href="/artists" class="mb-4 inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">
        ← Back to Artists
    </a>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
        <div class="flex flex-col md:flex-row">
            <!-- Image -->
            <div class="w-full shrink-0 md:w-72">
                <div class="h-64 bg-slate-100 md:h-full dark:bg-slate-700">
                    {#if artist.image_path}
                        <img 
                            src={artist.image_path} 
                            alt={artist.name} 
                            class="h-full w-full object-cover" 
                        />
                    {:else}
                        <div class="flex h-full w-full items-center justify-center text-slate-300 dark:text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                    {/if}
                </div>
            </div>

            <!-- Content -->
            <div class="flex flex-1 flex-col justify-between p-6">
                <div>
                    <div class="mb-3 flex items-center justify-between">
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                            Artist
                        </span>
                        <span class="font-mono text-xs text-slate-400 dark:text-slate-500">
                            #{artist.id}
                        </span>
                    </div>

                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                        {artist.name}
                    </h1>

                    {#if artist.image_path}
                        <p class="mt-3 break-all text-xs text-slate-400">
                            <span class="font-medium text-slate-500 dark:text-slate-400">Image:</span> {artist.image_path}
                        </p>
                    {/if}
                </div>

                <!-- Actions -->
                <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 dark:border-slate-700">
                    <a 
                        href="/artists/{artist.id}/edit" 
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-600 dark:hover:bg-slate-500"
                    >
                        Edit
                    </a>
                    
                    <form 
                        action="?/delete" 
                        method="POST" 
                        use:enhance={handleDelete}
                        class="inline"
                    >
                        <button 
                            type="submit" 
                            disabled={isDeleting}
                            class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50 disabled:text-red-300 dark:border-red-800 dark:text-red-400 dark:hover:bg-red-900/20"
                        >
                            {#if isDeleting}
                                Deleting...
                            {:else}
                                Delete
                            {/if}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>