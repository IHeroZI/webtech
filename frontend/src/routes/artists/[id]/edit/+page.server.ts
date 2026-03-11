import { fail, error, redirect } from '@sveltejs/kit';
import type { Action, PageServerLoad } from './$types';
import apiClient , {withAuth} from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ params, cookies}) => {
    const id = params.id; 
    const token = cookies.get('token');

    try {
        const response = await apiClient.get(`/artists/${id}`, withAuth(token));
        return {
            artist: response.data.data
        };
    } catch (err: any) {
        throw error(404, 'ไม่พบข้อมูลศิลปิน');
    }
};

export const actions: Action = {
    default: async ({ request, params, cookies }) => {
        const formData = await request.formData();
        const id = params.id;
        const token = cookies.get('token');
        
        formData.append('_method', 'PUT');
        
        try {
            await apiClient.post(`/artists/${id}`, formData, withAuth(token));
        
        } catch (err: any) {
            if (err.response?.status === 422) {
                const data = Object.fromEntries(formData);
                delete data.image; 
                
                return fail(422, {
                    errors: err.response.data.errors,
                    data: data 
                });
            }
        }
        
        throw redirect(303, `/artists/${id}`);
    }
}