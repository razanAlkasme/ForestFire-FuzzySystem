<?php

namespace App\Services;

class FuzzyEngine
{
    /**
     * حساب درجة الانتماء المثلثية
     */
    public function getMembership($x, $a, $b, $c)
    {
        if ($x <= $a || $x >= $c) return 0;
        if ($x == $b) return 1;
        if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
        if ($x > $b && $x < $c) return ($c - $x) / ($c - $b);
        return 0;
    }

    /**
     * معالجة القواعد وإعطاء النتيجة النهائية
     */
    public function runInference($temp, $wind, $dry)
{
    // 1. Fuzzification
    $t_cold = $this->getMembership($temp, 0, 10, 20);
    $t_med  = $this->getMembership($temp, 15, 25, 35);
    $t_hot  = $this->getMembership($temp, 30, 45, 55);

    $w_low  = $this->getMembership($wind, 0, 15, 30);
    $w_med  = $this->getMembership($wind, 25, 45, 65);
    $w_high = $this->getMembership($wind, 60, 85, 110);

    $d_wet  = $this->getMembership($dry, 0, 20, 40);
    $d_mid  = $this->getMembership($dry, 35, 55, 75);
    $d_very = $this->getMembership($dry, 70, 90, 110);

    $rules = [];

    // --- (2) تطبيق الـ 20 قاعدة ---

    // المستوى: كارثي (Catastrophic)
    $rules[] = ['level' => 'كارثي (Catastrophic)', 'value' => min($t_hot, $w_high, $d_very)]; // قاعدة 1
    $rules[] = ['level' => 'كارثي (Catastrophic)', 'value' => min($t_hot, $w_high)];          // قاعدة 2
    $rules[] = ['level' => 'كارثي (Catastrophic)', 'value' => min($t_hot, $d_very)];        // قاعدة 3

    // المستوى: عالي جداً (Very High)
    $rules[] = ['level' => 'عالي جداً (Very High)', 'value' => min($t_hot, $w_med, $d_very)]; // قاعدة 4
    $rules[] = ['level' => 'عالي جداً (Very High)', 'value' => min($t_med, $w_high, $d_very)]; // قاعدة 5
    $rules[] = ['level' => 'عالي جداً (Very High)', 'value' => min($w_high, $d_very)];        // قاعدة 6

    // المستوى: عالي (High)
    $rules[] = ['level' => 'عالي (High)', 'value' => min($t_hot, $w_low, $d_very)]; // قاعدة 7
    $rules[] = ['level' => 'عالي (High)', 'value' => min($t_med, $w_high)];         // قاعدة 8
    $rules[] = ['level' => 'عالي (High)', 'value' => min($t_hot, $d_mid)];          // قاعدة 9
    $rules[] = ['level' => 'عالي (High)', 'value' => min($w_high, $d_mid)];         // قاعدة 10

    // المستوى: متوسط (Medium)
    $rules[] = ['level' => 'متوسط (Medium)', 'value' => min($t_med, $w_med, $d_mid)]; // قاعدة 11
    $rules[] = ['level' => 'متوسط (Medium)', 'value' => min($t_med, $d_very)];        // قاعدة 12
    $rules[] = ['level' => 'متوسط (Medium)', 'value' => min($w_med, $d_very)];        // قاعدة 13
    $rules[] = ['level' => 'متوسط (Medium)', 'value' => min($t_hot, $w_low, $d_wet)]; // قاعدة 14

    // المستوى: منخفض (Low)
    $rules[] = ['level' => 'منخفض (Low)', 'value' => min($t_cold, $w_med)];          // قاعدة 15
    $rules[] = ['level' => 'منخفض (Low)', 'value' => min($t_med, $w_low, $d_wet)];  // قاعدة 16
    $rules[] = ['level' => 'منخفض (Low)', 'value' => min($t_cold, $d_mid)];          // قاعدة 17
    $rules[] = ['level' => 'منخفض (Low)', 'value' => min($w_low, $d_very)];          // قاعدة 18

    // المستوى: منخفض جداً (Very Low)
    $rules[] = ['level' => 'منخفض جداً (Very Low)', 'value' => min($t_cold, $w_low, $d_wet)]; // قاعدة 19
    $rules[] = ['level' => 'منخفض جداً (Very Low)', 'value' => min($t_cold, $w_low)];          // قاعدة 20

    // 3. Defuzzification
    return $this->getResult($rules);
}
  private function getResult($rules)
    {
        $maxRule = ['level' => 'غير معروف', 'value' => 0];

        foreach ($rules as $rule) {
            if ($rule['value'] > $maxRule['value']) {
                $maxRule = $rule;
            }
        }

        // إذا كانت القيمة 0، يعني لم تنطبق أي قاعدة
        if ($maxRule['value'] == 0) {
            $maxRule['level'] = "خطر منخفض جداً (أو بيانات غير كافية)";
        }

        return $maxRule;
    }
}