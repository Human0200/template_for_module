<template>
    <div class="right-column">
        <div class="title-content">
            <div class="t-content-left">
                <div class="t-content-title">Нужна лицензия?</div>
                <p>
                    Купите или продлите лицензию<br />
                    БУС или Битрикс24 через нас, и<br />
                    получите
                    <a href="https://lead-space.ru/crm/license/#ny_banner" target="_blank"
                        >бесплатные часы работы наших специалистов
                    </a>
                </p>
            </div>
            <div class="t-content-right">
                <div class="r-content-logo">
                    <img src="@/assets/images/bitrix24.svg" width="161" height="32" alt="Битрикс" />
                    <img src="@/assets/images/bitrix1c.svg" alt="1С" width="181" height="27" />
                </div>
                <a
                    class="r-button button-blue"
                    target="_blank"
                    href="https://lead-space.ru/crm/license/"
                    >Купить лицензию</a
                >
            </div>
        </div>

        <div class="service-content">
            <div class="t-content-left">
                <div class="service-content-title">Наши услуги:</div>
                <p>
                    Берем на себя комплекс услуг<br />
                    по увеличению прибыли вашего<br />
                    бизнеса под ключ
                </p>
                <div class="t-content-bottom">
                    <div class="t-c-crm">
                        <img
                            src="@/assets/images/crm-integration.svg"
                            alt="Внедрение CRM"
                            width="34"
                            height="28"
                        />
                        <span
                            >Внедрение CRM<br />
                            Битрикс24</span
                        >
                    </div>
                    <div class="t-c-dev">
                        <img
                            src="@/assets/images/vector.svg"
                            alt="Внедрение CRM"
                            width="31"
                            height="31"
                        />
                        <span
                            >Разработка и<br />
                            сопровождение сайтов</span
                        >
                    </div>
                </div>
            </div>
            <div class="t-content-right">
                <div class="r-content-logo">
                    <img src="@/assets/images/service.svg" alt="Услуги" />
                </div>
                <div class="t-c-button">
                    <div class="img-crm">
                        <img src="@/assets/images/one.svg" alt="Услуга 1" />
                    </div>
                    <div class="img-crm">
                        <img src="@/assets/images/two.svg" alt="Услуга 2" />
                    </div>
                    <div class="img-crm">
                        <img src="@/assets/images/three.svg" alt="Услуга 3" />
                    </div>
                    <div class="img-crm">
                        <img src="@/assets/images/four.svg" alt="Услуга 4" />
                    </div>
                    <div class="img-crm">
                        <img src="@/assets/images/five.svg" alt="Услуга 5" />
                    </div>
                    <div class="img-crm">
                        <img src="@/assets/images/six.svg" alt="Услуга 6" />
                    </div>
                </div>
            </div>
        </div>

        <div class="modules-section">
            <div class="link-content-title">
                <span>Каталог модулей</span>
                <a
                    class="modul-link"
                    href="https://marketplace.1c-bitrix.ru/partners/detail.php?ID=10694608.php"
                    target="_blank"
                >
                    Все модули
                </a>
            </div>
            <div class="link-block">
                <div v-for="module in modules" :key="module.id" class="link-module">
                    <img
                        class="link-module-src"
                        :src="module.image"
                        :alt="module.name"
                        width="100"
                        height="100"
                    />
                    <div class="link-module-info">
                        <p class="link-m-text">{{ module.name }}</p>
                        <a :href="module.link" target="_blank" class="link-module-link">Смотреть</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import ld from '@/assets/images/ld.svg'
import gis from '@/assets/images/gis.svg'
import yandex from '@/assets/images/yandex.svg'

interface Module {
    id: string
    name: string
    link: string
    image: string
}

const modules = ref<Module[]>([
    {
        id: '1',
        name: 'Ловец Лидов на сайт',
        image: ld,
        link: 'https://marketplace.1c-bitrix.ru/solutions/leadspace.leadcatcher/',
    },
    {
        id: '2',
        name: 'Отзывы с 2ГИС на сайт',
        image: gis,
        link: 'https://marketplace.1c-bitrix.ru/solutions/leadspace.gisreviewsslider/',
    },
    {
        id: '3',
        name: 'Отзывы с Яндекс.Карт на сайт',
        image: yandex,
        link: 'https://marketplace.1c-bitrix.ru/solutions/leadspace.yandexreviewsslider/',
    },
])
</script>
