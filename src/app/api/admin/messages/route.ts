import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { emailDeliveryNote, sendMessageReplyEmail } from '@/lib/email';

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id, reply } = await request.json();
  if (!reply?.trim()) return NextResponse.json({ error: 'Antwoord is verplicht.' }, { status: 400 });

  const supabase = await createServiceClient();
  const { data: message } = await supabase.from('contact_messages').select('*').eq('id', id).single();
  if (!message) return NextResponse.json({ error: 'Bericht niet gevonden.' }, { status: 404 });

  const emailResult = await sendMessageReplyEmail({
    to: message.email,
    name: message.name,
    subject: message.subject,
    reply: reply.trim(),
  });

  const { error } = await supabase.from('contact_messages').update({ status: 'replied' }).eq('id', id);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({
    success: true,
    message: `Antwoord verstuurd.${emailDeliveryNote(emailResult)}`,
  });
}

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id, status } = await request.json();
  const supabase = await createServiceClient();
  const { error } = await supabase.from('contact_messages').update({ status }).eq('id', id);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({ success: true });
}

export async function DELETE(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id } = await request.json();
  const supabase = await createServiceClient();
  const { error } = await supabase.from('contact_messages').delete().eq('id', id);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({ success: true });
}
