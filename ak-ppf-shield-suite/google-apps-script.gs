/**
 * AK PPF SHIELD — Google Sheets Auto-Sync Webhook (Apps Script)
 *
 * SETUP (1 minute):
 * 1. Create a new Google Sheet.
 * 2. Open Extensions -> Apps Script.
 * 3. Paste this entire file and click Save.
 * 4. Click Deploy -> New deployment -> Web app:
 *      Execute as: Me
 *      Who has access: Anyone
 * 5. Copy the Web App URL (https://script.google.com/macros/s/.../exec)
 * 6. Paste it in WordPress Admin -> AK Shield Suite -> Google Apps Script Webhook URL.
 */

function doPost(e) {
  try {
    var ss = SpreadsheetApp.getActiveSpreadsheet();
    var data = JSON.parse(e.postData.contents || '{}');

    if (data.type === 'auth_event') {
      var authSheet = ss.getSheetByName('User_Logins') || ss.insertSheet('User_Logins');
      if (authSheet.getLastRow() === 0) {
        authSheet.appendRow(['Timestamp', 'Event Type', 'User Name', 'Email', 'IP Address', 'Device / Browser']);
      }
      authSheet.appendRow([
        data.timestamp || new Date().toISOString(),
        data.event_type || 'Sign In',
        data.name || '',
        data.email || '',
        data.ip || '',
        data.device || ''
      ]);
    } else {
      var bookSheet = ss.getSheetByName('Bookings_And_Payments') || ss.insertSheet('Bookings_And_Payments');
      if (bookSheet.getLastRow() === 0) {
        bookSheet.appendRow([
          'Timestamp', 'Booking ID', 'Name', 'Phone', 'Address',
          'State / City', 'Services Added', 'Consultation Tier',
          'Payment Method', 'Total INR', 'Status'
        ]);
      }
      bookSheet.appendRow([
        data.timestamp || new Date().toISOString(),
        data.booking_id || '',
        data.name || '',
        data.phone || '',
        data.address || '',
        data.state_city || '',
        data.services || '',
        data.consultation || 'None',
        data.payment_method || '',
        data.total_inr || 0,
        data.status || 'New'
      ]);
    }

    return ContentService
      .createTextOutput(JSON.stringify({ ok: true }))
      .setMimeType(ContentService.MimeType.JSON);
  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({ ok: false, error: String(err) }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}

function doGet() {
  return ContentService
    .createTextOutput('AK PPF Shield Webhook Active')
    .setMimeType(ContentService.MimeType.TEXT);
}
