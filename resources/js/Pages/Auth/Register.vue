<script setup>
import { computed } from 'vue';
import PasswordStrengthMeter from '@/Components/PasswordStrengthMeter.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const passwordErrors = computed(() => {
    const err = form.errors.password;
    if (!err) return '';
    // Se a mensagem for de confirmação, não exibe aqui; exibe embaixo de Confirmar senha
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
</script>

<template>
    <GuestLayout>
        <Head :title="t('auth.register.title')" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" :value="t('auth.register.name')" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" :value="t('auth.register.email')" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <!-- Campo Senha -->
            <div class="mt-4">
                <InputLabel for="password" :value="t('auth.register.password')" />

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

            <!-- Campo Confirmar Senha -->
            <div class="mt-4">
                <InputLabel
                    for="password_confirmation"
                    :value="t('auth.register.password_confirmation')"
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
                <Link
                    :href="route('login')"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    {{ t('auth.register.already_registered') }}
                </Link>

                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    {{ t('auth.register.submit') }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>