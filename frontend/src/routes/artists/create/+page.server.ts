import { fail, redirect } from '@sveltejs/kit';
import type { Actions } from './$types';
import apiClient, {withAuth} from '$lib/server/api-client.server'

export const actions: Actions = {
    default: async ({ request, cookies }) => {
        const formData = await request.formData();
        const name = formData.get('name');
        const token = cookies.get('token');

        try {
            const response = await apiClient.post('/artists', {
                name: name?.toString() || ''
            } , withAuth(token));
            
            const newArtistId = response.data.data.id;
            
            throw redirect(303, `/artists/${newArtistId}`);

        } catch (error: any) {
            if (error.status === 303) throw error;

            if (error.response?.status === 422) {
                const data = Object.fromEntries(formData);
                delete data.image;

                return fail(422, {
                    errors: error.response.data.errors,
                    data: data 
                });
            }
            console.log(error);
            return fail(500, { message: 'เกิดข้อผิดพลาดในการบันทึกข้อมูล' });
        }
    }
};