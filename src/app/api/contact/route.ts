import { NextResponse } from 'next/server';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { sendContactNotificationEmail } from '@/lib/email';

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  try {
    const { name, email, subject, message } = await request.json();

    if (!name || !email || !subject || !message) {
      return NextResponse.json({ error: 'Vul alle velden in.' }, { status: 400 });
    }

    const supabase = await createServiceClient();
    const { error } = await supabase.from('contact_messages').insert({
      name,
      email,
      subject,
      message,
      status: 'unread',
    });

    if (error) {
      return NextResponse.json({ error: 'Fout bij het verzenden van uw bericht.' }, { status: 500 });
    }

    const emailResult = await sendContactNotificationEmail({ name, email, subject, message });

    let responseMessage = 'Bedankt voor uw bericht! We nemen zo snel mogelijk contact met u op.';
    if (emailResult.customer) {
      responseMessage += ' U ontvangt een bevestiging per e-mail.';
    }

    return NextResponse.json({ message: responseMessage });
  } catch {
    return NextResponse.json({ error: 'Er is een fout opgetreden.' }, { status: 500 });
  }
}
