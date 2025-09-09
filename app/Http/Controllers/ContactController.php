<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function sendEmail(Request $request)
    {
        // Validasi data form
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'organization' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt,zip|max:10240', // Max 10MB per file
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek wajib dipilih.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
            'attachments.*.file' => 'File yang diunggah tidak valid.',
            'attachments.*.mimes' => 'File harus berformat: jpg, jpeg, png, gif, pdf, doc, docx, txt, atau zip.',
            'attachments.*.max' => 'Ukuran file maksimal 10MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            \Log::info('Starting contact form processing', [
                'name' => $request->name,
                'email' => $request->email,
                'has_files' => $request->hasFile('attachments'),
            ]);

            // Handle file uploads
            $attachments = [];
            $attachmentPaths = [];
            
            if ($request->hasFile('attachments')) {
                \Log::info('Processing file attachments');
                $uploadedFiles = $request->file('attachments');
                
                foreach ($uploadedFiles as $file) {
                    if ($file->isValid()) {
                        // Generate unique filename
                        $originalName = $file->getClientOriginalName();
                        $extension = $file->getClientOriginalExtension();
                        $filename = date('Y-m-d_H-i-s') . '_' . uniqid() . '_' . $originalName;
                        
                        // Store file in contact_attachments directory
                        $path = $file->storeAs('contact_attachments', $filename, 'public');
                        
                        $attachments[] = [
                            'original_name' => $originalName,
                            'filename' => $filename,
                            'path' => $path,
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType(),
                        ];
                        
                        $attachmentPaths[] = storage_path('app/public/' . $path);
                    }
                }
            }

            // Data untuk email
            $emailData = [
                'name' => $request->name,
                'email' => $request->email,
                'organization' => $request->organization,
                'subject' => $request->subject,
                'message' => $request->message,
                'attachments' => $attachments,
                'sent_at' => now()->format('d F Y, H:i:s'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ];

            // Kirim email ke CSIRT dengan attachments
            \Log::info('Sending email to CSIRT', [
                'to' => 'csirt@purwakartakab.go.id',
                'attachments_count' => count($attachments),
            ]);
            
            // Simplified email sending for debugging
            Mail::raw("Pesan kontak dari: {$request->name} ({$request->email})\n\nOrganisasi: {$request->organization}\n\nSubjek: {$request->subject}\n\nPesan:\n{$request->message}", function ($mail) use ($request) {
                $mail->to('csirt@purwakartakab.go.id', 'Purwakarta-CSIRT')
                     ->subject('Pesan Kontak: ' . $request->subject)
                     ->from('noreply@purwakartakab.go.id', 'Contact Form');
            });

            \Log::info('Email to CSIRT sent successfully');

            // Kirim auto-reply ke pengirim  
            \Log::info('Sending auto-reply email');
            
            Mail::raw("Terima kasih telah menghubungi Purwakarta-CSIRT.\n\nPesan Anda telah kami terima dan akan segera ditindaklanjuti.\n\nSalam,\nPurwakarta-CSIRT Team", function ($mail) use ($request) {
                $mail->to($request->email, $request->name)
                     ->subject('Terima kasih telah menghubungi Purwakarta-CSIRT')
                     ->from('noreply@purwakartakab.go.id', 'Purwakarta-CSIRT');
            });

            \Log::info('Auto-reply email sent successfully');

            // Log successful submission
            \Log::info('Contact form submitted successfully', [
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'attachments_count' => count($attachments),
                'ip' => $request->ip(),
            ]);

            $successMessage = 'Pesan Anda telah berhasil dikirim!';
            if (count($attachments) > 0) {
                $successMessage .= ' Tim kami akan segera meninjau lampiran yang Anda kirimkan.';
            }
            $successMessage .= ' Tim kami akan segera merespons.';

            return redirect()->back()->with('success', $successMessage);

        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage(), [
                'name' => $request->name,
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return redirect()->back()
                ->with('error', 'Maaf, terjadi kesalahan saat mengirim pesan. Silakan coba lagi atau hubungi kami langsung.')
                ->withInput();
        }
    }
}
