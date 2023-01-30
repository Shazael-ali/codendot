<script setup lang="ts">
import { Login } from '@/forms/login';
import { createModel } from '@/hooks/model';
import { api } from '@/lib/api';
import { info } from '@/lib/init';
import { onUnmounted, ref } from 'vue';
import Button from './Button.vue';
import StringInput from './form/inputs/StringInput.vue';
// import imageUrl from './images/favicon.png';
type Props = {
    title?: string
    redirectUrl?: string
}

const { title, redirectUrl } = defineProps<Props>()

const button = ref<any>(null)

const [model, newModel, destroyModel] = createModel(Login)

newModel()

const login = () => {
    const btn: any = button.value
    model.value?.validate()?.then((valid: boolean) => {
        if (valid) {
            const stop = btn.start()
            api().post('/login', model.value?.data ?? {}).then(({ data }: any) => {
                stop()
                if (data.code === 200) {
                    const form = document.createElement("form")
                    form.name = "login"
                    form.method = "POST"
                    form.action = `${info()?.url?.self}/Login`
                    form.style.visibility = "hidden"
                    form.style.width = "0px"
                    form.style.height = "0px"
                    form.style.overflow = "hidden"
                    form.style.opacity = "0"

                    const tokenInput = document.createElement("input")
                    tokenInput.type = "hidden"
                    tokenInput.name = "token"
                    tokenInput.value = data.token
                    form.appendChild(tokenInput)

                    const expireInput = document.createElement("input")
                    expireInput.type = "hidden"
                    expireInput.name = "expire"
                    expireInput.value = data.expire
                    form.appendChild(expireInput)

                    const redirectUrlInput = document.createElement("input")
                    redirectUrlInput.type = "hidden"
                    redirectUrlInput.name = "redirectUrl"
                    redirectUrlInput.value = redirectUrl ?? ""
                    form.appendChild(redirectUrlInput)

                    document.body.appendChild(form)
                    form.submit()
                }
            }).catch(() => {
                stop()
            })
        }
    })
}

onUnmounted(() => {
    destroyModel()
})
</script>
<style scoped lang="scss">
@import "@scss/config/config";
@import "@scss/bootstrap";
@import "@scss/mixins/font-size";
@import "@scss/mixins/responsive";

form {
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16);
    padding: 50px 25px 25px;
    border-radius: 20px;
    width: 360px;
    position: relative;
    background: $white;

    @include xs() {
        width: 310px;
    }

    &:before {
        $size: 100px;
        content: "";
        width: $size;
        height: $size;
        display: block;
        background: url('#{$imagesPath}/logo.png') no-repeat center $white;
        background-size: $size auto;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16);
        border-radius: 50%;
        position: absolute;
        top: calc(-1 * $size / 2);
        left: 50%;
        transform: translateX(-50%);
    }

    .title {
        margin: 0;
        padding: 35px 0 50px;
        @include font-size(1.2);
        text-align: center;
        color: $gray-6;
    }

    .action {
        margin-top: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        .btn {
            --bs-btn-padding-x: .75rem;
            --bs-btn-padding-y: .75rem;
            --bs-btn-border-radius: 2rem;
            --bs-btn-font-size: 1.2rem;
            --bs-btn-font-weight: 600;
            width: 100%;
            text-transform: uppercase;
        }
    }
}
</style>
<style lang="scss">
@import "@mdi/font/scss/materialdesignicons";
@import "@scss/config/config";
@import "@scss/mixins/font-size";
@import "@scss/mixins/mdi";

.login-form {
    .field-wrapper {

        .input {
            position: relative;
            display: flex;
            flex-direction: row;
            align-items: center;
            border-bottom: 1px solid $gray-3 !important;

            &:before {
                color: $blue;
                @include font-size(1.5);
            }

            .form-control {
                border: none !important;
                border-radius: 0 !important;
                flex: auto;

                &:focus {
                    box-shadow: none;
                }
            }
        }

        .invalid-feedback {
            display: flex;
            width: 100%;
        }

        &-username {
            .input {
                &:before {
                    @include mdi('account-outline')
                }
            }
        }

        &-password {
            .input {
                &:before {
                    @include mdi('lock-outline')
                }
            }
        }
    }
}
</style>
<template>
    <form v-if="model" @submit.prevent="login" class="login-form">
        <slot>
            <h2 class="title">{{ title }}</h2>
        </slot>
        <div class="mb-4">
            <StringInput :field="model.username" no-label :placeholder="model.username.label" />
        </div>
        <div>
            <StringInput type="password" :field="model.password" no-label :placeholder="model.password.label" />
        </div>
        <div class="action">
            <Button type="submit" class="btn btn-blue text-light" ref="button">
                Login
            </Button>
        </div>
    </form>
</template>
