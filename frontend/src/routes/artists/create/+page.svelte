<script lang="ts">
    import { enhance } from '$app/forms';
    import type { SubmitFunction } from './$types';
    import type { ActionData } from './$types';

    let { form }: { form: ActionData } = $props();

    let isSubmitting = $state(false);
    let previewUrl: string | null = $state(null);

    const handleSubmit: SubmitFunction = () => {
        isSubmitting = true;

        return async ({ update }) => {
            await update();
            isSubmitting = false;
        };
    };

    const handleFileChange = (e: Event) => {
        const input = e.target as HTMLInputElement;
        if (input.files?.[0]) {
            previewUrl = URL.createObjectURL(input.files[0]);
        }
    };
</script>

<div class="mx-auto max-w-md px-4 py-8">
    <!-- Back link -->
    <a href="/artists" class="mb-4 inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">
        ← Back to Artists
    </a>

    <div class="rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">
        <h1 class="mb-6 text-lg font-bold text-slate-900 dark:text-white">Create New Artist</h1>

        <form 
            method="POST" 
            enctype="multipart/form-data"
            use:enhance={handleSubmit} 
            class="space-y-5"
        >
            <!-- Name -->
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                    Artist Name
                </label>
                <input 
                    type="text" 
                    name="name"
                    id="name"
                    placeholder="Enter artist name..."
                    disabled={isSubmitting} 
                    value={form?.data?.name ?? ''}
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 disabled:bg-slate-50 disabled:text-slate-400 dark:border-slate-600 dark:bg-slate-700 dark:text-white
                           {form?.errors?.name ? 'border-red-400 bg-red-50 dark:border-red-500' : ''}"
                />
                {#if form?.errors?.name}
                    <p class="mt-1 text-sm text-red-500">{form.errors.name[0]}</p>
                {/if}
            </div>

            <!-- Profile Image -->
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                    Profile Image
                </label>
                
                {#if previewUrl}
                    <div class="mb-3 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-600">
                        <img src={previewUrl} alt="Preview" class="h-36 w-full object-cover" />
                    </div>
                {/if}

                <label class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 transition hover:border-blue-400 hover:bg-slate-50 dark:border-slate-600 dark:hover:border-blue-500 dark:hover:bg-slate-700/50">
                    <span class="text-sm text-slate-500 dark:text-slate-400">Click to upload an image</span>
                    <span class="mt-1 text-xs text-slate-400">PNG, JPG, GIF up to 10MB</span>
                    <input 
                        type="file" 
                        name="image"
                        id="image"
                        accept="image/*"
                        onchange={handleFileChange}
                        disabled={isSubmitting}
                        class="hidden"
                    />
                </label>
                {#if form?.errors?.image}
                    <p class="mt-1 text-sm text-red-500">{form.errors.image[0]}</p>
                {/if}
            </div>

            <!-- Error message -->
            {#if form?.message}
                <div class="rounded-lg bg-red-50 p-3 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-400">
                    {form.message}
                </div>
            {/if}

            <!-- Submit -->
            <button 
                type="submit" 
                disabled={isSubmitting}
                class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:bg-blue-300 flex items-center justify-center gap-2 dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                {isSubmitting ? 'Saving...' : 'Save Artist'}
            </button>
        </form>
    </div>
</div>