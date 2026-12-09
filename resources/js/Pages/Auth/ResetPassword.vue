<script setup>
import PasswordStrengthMeter from '@/Components/PasswordStrengthMeter.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useTranslation } from '@/Composables/useTranslation';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const { t } = useTranslation();

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const passwordErrors = computed(() => {
    const err = form.errors.password;
    if (!err) return '';
    if (
        err === 'validation.confirmed' ||
        err.toLowerCase().includes('confirmação') ||
        err.toLowerCase().includes('confirmation')
    ) {
        return '';
    }
    return err;
});

const confirmationError = computed(() => {
    if (form.errors.password_confirmation) {
        return form.errors.password_confirmation;
    }
    const err = form.errors.password;
    if (
        err === 'validation.confirmed' ||
        (err && (err.toLowerCase().includes('confirmação') || err.toLowerCase().includes('confirmation')))
    ) {
        return err;
    }
    return '';
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head :title="t('auth.reset_password.title')" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" :value="t('auth.reset_password.email')" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" :value="t('auth.reset_password.password')" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />

                <PasswordStrengthMeter :password="form.password" />

                <InputError class="mt-2" :message="passwordErrors" />
            </div>

            <div class="mt-4">
                <InputLabel
                    for="password_confirmation"
                    :value="t('auth.reset_password.password_confirmation')"
                />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <InputError
                    class="mt-2"
                    :message="confirmationError"
                />
            </div>

            <div class="mt-4 flex items-center justify-end">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    {{ t('auth.reset_password.submit') }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>