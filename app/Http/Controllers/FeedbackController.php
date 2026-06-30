<?php

namespace App\Http\Controllers;

use App\Events\FeedbackEvent;
use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;

class FeedbackController extends Controller
{

    public function __invoke(FeedbackRequest $request): RedirectResponse
    {

        $attachName = '';
        $attachFile = '';
        if ($request->hasFile('attach')) {
            $attach = $request->file('attach');
            $attachName = profile()->id . '_' . time() . '.' . $attach->extension();
            $attachFile = $attach->move(public_path('attach'), $attachName);
        }

        $feedback = [
            'profile_id' => profile()->id,
            'client_name' => profile()->name,
            'company_name' => profile()->company_name,
            'email' => profile()->email,
            'attach' => $attachName,
            'is_confidential' => $request->validated('is_confidential', 0),
            'comment' => $request->validated('comment', 0),
            'type' => $request->validated('type'),
        ];

        $feedback = Feedback::create($feedback);

        event(new FeedbackEvent($feedback));

        return redirect()->route('pages.show', ['alias' => 'thanks_message']);

        // dd($request->validated());



        // if (profile()->contact) {
        //     $feedback['contacts'] = profile()->contact;
        // }

        // if (!profile()->manager_email) {
        //     profile()->manager_email = setting('email_to_other');
        // }

        // // выделяю только первый емайл
        // $email_to = trim(explode(';', profile()->manager_email)[0]);

        // if ($request->get('feedback_type') == config('constants.emailTo.manager')) {
        //     $email_headers['subject'] = 'Обратная связь';
        //     $email_headers['email_to'] = $email_to; //$user->email;
        // } elseif ($request->get('feedback_type') == config('constants.emailTo.head')) {
        //     $email_headers['subject'] = 'Жалоба директору';
        //     $email_headers['email_to'] = setting('email_to_head'); //$user->email;
        // } elseif ($request->get('feedback_type') == config('constants.emailTo.claim')) {
        //     $email_headers['subject'] = 'Жалоба на демпинг';
        //     $email_headers['email_to'] = $email_to; //$user->email;
        //     if ($request->has('id_1c')) {
        //         $item = Item::where('1c_id', $request->get('id_1c'))->first();
        //         $feedback['item_id'] = $item->code;
        //         $feedback['item_name'] = $item->name;
        //     }
        // } elseif ($request->get('feedback_type') == config('constants.emailTo.discount')) {
        //     $email_headers['subject'] = 'Хочу дешевле';
        //     $email_headers['email_to'] = $email_to; //$user->email;
        //     if ($request->has('id_1c')) {
        //         $item = Item::where('id', $request->get('id_1c'))->first();
        //         $feedback['item_id'] = $item->code;
        //         $feedback['item_name'] = $item->name;
        //     }
        // }

        // $email_headers['email_from'] = setting('email_from');
        // $email_headers['headers_from'] = 'Alfastok';

        // \Log::info(Carbon::parse('now') . 'Feedback : ' . print_r($feedback, true));
        // \Log::info(Carbon::parse('now') . 'Header : ' . print_r($email_headers, true));

        // \Mail::send('emails.feedback', ['feedback' => $feedback], function ($message) use ($email_headers, $attachFile) {
        //     $message->from($email_headers['email_from'], $email_headers['headers_from']);
        //     $message->to($email_headers['email_to'])->subject($email_headers['subject']);
        //     if ($attachFile) {
        //         $message->attach($attachFile->getPathname());
        //     }
        // });
    }
}
