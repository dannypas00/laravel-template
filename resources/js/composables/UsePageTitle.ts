import { onMounted } from 'vue';

export const usePageTitle = (title?: string) => {
    if (title) {
        onMounted(() => {
            const element = document.getElementById('page-title');
            if (element) {
                element.innerText = title;
            }
        });
    }

    return {};
};
