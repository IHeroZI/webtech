
import { error, redirect, fail } from '@sveltejs/kit';
import type { PageServerLoad, Actions } from './$types';
import apiClient, { withAuth } from '$lib/server/api-client.server'  // import withAuth

export const load: PageServerLoad = async ({ params, cookies }) => {
    const id = params.id;
    const token = cookies.get('token');

    try {
        const response = await apiClient.get(`/artists/${id}`, withAuth(token)); // ส่ง token ไปกับ request ของ apiClient
        let artist = null;
        if (response.status === 200) {
            artist = response.data.data;
        }
        return {
            artist
        };
    } catch (err: any) {

        if (err.response.status == 404) {
            error(404, {
                message: `Artist ID ${id} not found`
            });
        } else if(err.response?.status === 401 || err.response?.status === 403) {
            // ลบ Cookie ทิ้ง แล้วกลับไปหน้า Login
            cookies.delete('token', { path: '/' });
            throw redirect(303, '/login');
        } else {
            throw err;
        }   
    }
}

export const actions: Actions = {
    delete: async ({ params }) => {
        try {
            await apiClient.delete(`/artists/${params.id}`);
            
        } catch (err: any) {
            return fail(500, { 
                message: 'ไม่สามารถลบข้อมูลได้ กรุณาลองใหม่' 
            });
        }
        throw redirect(303, '/artists');
    }
};