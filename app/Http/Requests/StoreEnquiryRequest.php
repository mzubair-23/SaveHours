<?php

namespace App\Http\Requests;

use App\Rules\NoSpamLinks;
use App\Support\CallTimes;
use App\Support\FormGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEnquiryRequest extends FormRequest
{
    private const JOB_APPLICATION = [
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['nullable', 'string', 'max:40'],
        'portfolio' => ['nullable', 'string', 'max:255'],
        'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:5120'],
        'message' => ['required', 'string', 'max:5000'],
        'privacy_agree' => ['accepted'],
    ];

    /** Forms on the product subdomains. */
    private const PRODUCT = [
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['nullable', 'string', 'max:40'],
        'company' => ['nullable', 'string', 'max:150'],
        'interest' => ['required', 'string', 'max:100'],
        'message' => ['nullable', 'string', 'max:5000'],
        'privacy_agree' => ['accepted'],
    ];

    /**
     * Extra fields of each website form, keyed by its hidden "form_name" value.
     * Every form also has an email address.
     */
    private const FORMS = [
        'Job Application: Project Manager' => self::JOB_APPLICATION,
        'Job Application: Software Engineer' => self::JOB_APPLICATION,
        'Product: Easy Tax Return' => self::PRODUCT,
        'Product: Smart Job Assistant' => self::PRODUCT,
        'Product: Business Chat Bots' => self::PRODUCT,
        'Product: AI Voice Agents' => self::PRODUCT,
        'Product: CRM & Sales Automation' => self::PRODUCT,
        'Newsletter' => [],
        'Contact' => [
            'topic' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:150'],
            'team_size' => ['nullable', 'string', 'max:50'],
            'budget' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:5000'],
            'privacy_agree' => ['accepted'],
        ],
        'Strategy Call Booking' => [
            'booking_date' => ['required', 'date_format:Y-m-d'],
            'booking_time' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:100'],
            'team_size' => ['required', 'string', 'max:50'],
            'budget' => ['nullable', 'string', 'max:50'],
            'goals' => ['nullable', 'array', 'max:10'],
            'goals.*' => ['string', 'max:100'],
            'biggest_task' => ['required', 'string', 'max:5000'],
        ],
        'Integration Request' => [
            'name' => ['required', 'string', 'max:120'],
            'tool_name' => ['required', 'string', 'max:250'],
            'message' => ['required', 'string', 'max:3000'],
            'privacy_agree' => ['accepted'],
        ],
    ];

    /** Short fields where a link or line break is only ever spam. */
    private const PLAIN_TEXT = ['name', 'phone', 'company', 'topic', 'interest', 'industry', 'team_size', 'budget'];

    private const MESSAGES = ['message', 'biggest_task', 'tool_name'];

    /**
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        $formName = $this->input('form_name');
        $fields = is_string($formName) ? self::FORMS[$formName] ?? [] : [];

        if (isset($fields['booking_time'])) {
            $fields['booking_time'][] = Rule::in(CallTimes::all());
        }

        foreach ($fields as $name => $rules) {
            if (in_array($name, self::PLAIN_TEXT, true)) {
                $fields[$name][] = new NoSpamLinks;
                $fields[$name][] = 'not_regex:/[\r\n]/';
            } elseif (in_array($name, self::MESSAGES, true)) {
                $fields[$name][] = new NoSpamLinks(3);
            }
        }

        return [
            'form_name' => ['required', 'string', Rule::in(array_keys(self::FORMS))],
            'email' => ['required', 'string', 'email', 'max:254'],
            ...$fields,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $cv = 'Please attach your CV as a PDF or Word file, up to 5 MB.';

        return [
            'email.email' => 'Please enter a valid email address.',
            'booking_time.in' => 'Please choose one of the listed times.',
            'cv.*' => $cv,
        ];
    }

    /**
     * Checks that only matter once the fields themselves are valid.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || $this->isSpam()) {
                return;
            }

            if ($error = FormGuard::tokenError($this->input('form_token'))) {
                $validator->errors()->add('form_token', $error);
            } elseif (! FormGuard::passesTurnstile($this->input('cf-turnstile-response'), $this->ip())) {
                $validator->errors()->add('turnstile', 'We could not confirm you are human. Please try again.');
            }
        }];
    }

    /**
     * Real visitors never see or fill the hidden "fax_number" field.
     */
    public function isSpam(): bool
    {
        return $this->filled('fax_number');
    }

    /**
     * The submitted values to include in the email.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return Arr::except($this->validated(), ['form_name', 'cv']);
    }
}
