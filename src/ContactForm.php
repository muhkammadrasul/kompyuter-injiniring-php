<?php
declare(strict_types=1);

namespace App;

/** Aloqa formasi mantig'i: aloqa.php (oddiy POST) va api/contact.php (AJAX) ikkalasi ham shundan foydalanadi. */
final class ContactForm
{
    public function __construct(private Inquiry $inquiries = new Inquiry())
    {
    }

    /** @return array{ok:bool,errors:array<string,string>,message:string,status:int} */
    public function submit(array $input, string $ip): array
    {
        // Honeypot: botlar ko'rinmas "website" maydonini to'ldiradi — jimgina "muvaffaqiyat" qaytaramiz.
        if (trim((string)($input['website'] ?? '')) !== '') {
            return ['ok' => true, 'errors' => [], 'message' => 'Rahmat! Murojaatingiz qabul qilindi.', 'status' => 200];
        }

        $v = new Validator($input);
        $v->required('full_name', 'Ism-familiya')->min('full_name', 'Ism-familiya', 3)->max('full_name', 'Ism-familiya', 120)
          ->required('email', 'Elektron pochta')->email('email', 'Elektron pochta')->max('email', 'Elektron pochta', 150)
          ->phone('phone', 'Telefon raqam')
          ->required('subject', 'Mavzu')->min('subject', 'Mavzu', 3)->max('subject', 'Mavzu', 150)
          ->required('message', 'Xabar')->min('message', 'Xabar', 10)->max('message', 'Xabar', 3000);

        if (!$v->passes()) {
            return ['ok' => false, 'errors' => $v->errors(), 'message' => 'Iltimos, xatolarni to‘g‘rilang.', 'status' => 422];
        }

        $limit = (int)Config::get('security.contact_per_hour', 5);
        try {
            $id = $this->inquiries->createIfUnderLimit([
                'full_name' => $v->value('full_name'),
                'email'     => $v->value('email'),
                'phone'     => $v->value('phone'),
                'subject'   => $v->value('subject'),
                'message'   => $v->value('message'),
            ], $ip, $limit);
        } catch (BusyException) {
            return ['ok' => false, 'errors' => [], 'message' => 'Server hozir band. Bir necha soniyadan keyin qayta urinib ko‘ring.', 'status' => 503];
        }
        if ($id === null) {
            return ['ok' => false, 'errors' => [], 'message' => 'Juda ko‘p murojaat yuborildi. Iltimos, bir ozdan keyin urinib ko‘ring.', 'status' => 429];
        }

        return ['ok' => true, 'errors' => [], 'message' => 'Rahmat! Murojaatingiz qabul qilindi. Tez orada javob beramiz.', 'status' => 201];
    }
}
