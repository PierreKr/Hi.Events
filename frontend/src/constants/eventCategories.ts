import {useGetEventCategories} from "../queries/useGetEventCategories.ts";

export interface EventCategoryOption {
    id: string;
    name: string;
    emoji: string;
}

export const useEventCategories = (): EventCategoryOption[] => {
    const {data} = useGetEventCategories();

    return (data?.data ?? []).map((category) => ({
        id: category.key,
        name: category.name,
        emoji: category.emoji ?? '',
    }));
};
