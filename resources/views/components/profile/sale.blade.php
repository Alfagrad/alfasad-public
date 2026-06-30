<div class="p-3 ">
    <h5 class="text-lg font-bold text-main">Группа клиентов по реализации продукции</h5>
    <div class="flex justify-center mb-8 mt-8 position-relative">
        <span class="sum-realization-border-0 absolute">0р.</span>
        <div class="w-1/3 text-center p-2 border border-solid border-breezy-dark" id="group-c">C</div>
        <span class="sum-realization-border-1 absolute">10000р.</span>
        <div class="w-1/3 text-center p-2 border border-solid border-breezy-dark" id="group-b">B</div>
        <span class="sum-realization-border-2 absolute">40000р.</span>
        <div class="w-1/3 text-center p-2 border border-solid border-breezy-dark" id="group-a">A</div>
    </div>
</div>

<div class="flex gap-3 items-center">
    <x-dynamic-component :component="'svg.realization_money'" />
    <span>Ваши покупки за год:
        <span class="color-error-dark p-sm header_debt_my-debt_" title="Выши покупки, год - {{ $realization_sum = profile()->profileRealization->realization_sum ?? 0 }} руб">
            {{ round($realization_sum) }} руб
        </span>
    </span>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const realizationSum = {{ $realization_sum }};

        const groupThresholds = {
            'C': 9999, // группа C: 0 - 10,000 руб
            'B': 39999, // группа B: 10,000 - 40,000 руб
            'A': 40000 // группа A: 40,000+ руб
        };

        // livebar colors
        const groupColors = {
            'A': 'rgb(100,255,100)',
            'B': 'rgb(100,255,100)',
            'C': 'rgb(100,255,100)',
        };

        function fillGroupsProportionally() {
            const groupC = document.getElementById('group-c');
            const groupB = document.getElementById('group-b');
            const groupA = document.getElementById('group-a');

            // Сбрасываем фон
            groupC.style.background = '';
            groupB.style.background = '';
            groupA.style.background = '';

            let cFill = 0;
            let bFill = 0;
            let aFill = 0;

            if (realizationSum <= 0) {
                // nothing to colorize return;
            }
            // Группа C 
            if (realizationSum <= groupThresholds['C']) {
                cFill = (realizationSum / groupThresholds['C']) * 100;
            } else {
                cFill = 100;
                // Группа B 
                const remainingAfterC = realizationSum - groupThresholds['C'];
                const bRange = groupThresholds['B'] - groupThresholds['C'];
                if (remainingAfterC <= bRange) {
                    bFill = (remainingAfterC / bRange) * 100;
                } else {
                    bFill = 100;
                    // Группа A 
                    const remainingAfterB = realizationSum - groupThresholds['B'];
                    const aRange = groupThresholds['A'] - groupThresholds['B'];

                    if (remainingAfterB <= aRange) {
                        aFill = (remainingAfterB / aRange) * 100;
                    } else {
                        aFill = 100;
                        // Превысили максимальный порог 
                    }
                }
            }
            // Применяем градиентное заполнение 
            groupC.style.background = `linear-gradient(90deg, ${groupColors['C']} ${cFill}%, transparent ${cFill}%)`;
            groupB.style.background = `linear-gradient(90deg, ${groupColors['B']} ${bFill}%, transparent ${bFill}%)`;
            groupA.style.background = `linear-gradient(90deg, ${groupColors['A']} ${aFill}%, transparent ${aFill}%)`;
            // Добавляем текст с процентами (опционально)

            addPercentageLabels(cFill, bFill, aFill);
        }

        function addPercentageLabels(cPercent, bPercent, aPercent) {
            // Добавляем новые подписи
            const labels = [{
                    percent: cPercent,
                    element: document.getElementById('group-c')
                },
                {
                    percent: bPercent,
                    element: document.getElementById('group-b')
                },
                {
                    percent: aPercent,
                    element: document.getElementById('group-a')
                }
            ];

            labels.forEach((label, index) => {
                if (label.percent > 0) {
                    const percentageEl = document.createElement('div');
                    percentageEl.className = `group-percentage-${index} text-xs text-center mt-1 absolute`;
                    percentageEl.textContent = `${Math.round(label.percent)}%`;
                    percentageEl.style.color = 'rgb(174 13 54)';
                    percentageEl.style.fontWeight = 'bold';
                    label.element.parentNode.insertBefore(percentageEl, label.element.nextSibling);
                }
            });
        }

        fillGroupsProportionally();
    });
</script>

<style>
    .flex.justify-center.mb-8.mt-8.position-relative {
        position: relative;
    }

    .sum-realization-border-0 {
        left: 0;
        bottom: -16px;
        color: rgb(174 13 54);
        font-size: 12px;
    }

    .sum-realization-border-1
    {
        left: 28%;
        bottom: -16px;
        color: rgb(174 13 54);
        font-size: 12px;
    }

    .sum-realization-border-2
    {
        left: 62%;
        bottom: -16px;
        color: rgb(174 13 54);
        font-size: 12px;
    }

    /* Добавляем анимацию для плавного изменения цвета */
    #group-a,
    #group-b,
    #group-c {
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .group-percentage-0 {
        top: -23px;
        left: 14%;
    }

    .group-percentage-1 {
        top: -23px;
        left: 48%;
    }

    .group-percentage-2 {
        top: -23px;
        left: 81%;
    }

    @media (max-width: 768px) {
        span {
            font-size: 13px;
        }
    }
</style>
