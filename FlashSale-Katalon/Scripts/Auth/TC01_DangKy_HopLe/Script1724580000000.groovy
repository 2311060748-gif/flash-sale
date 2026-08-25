import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import internal.GlobalVariable

/*=================================================================
 * TC01: ĐĂNG KÝ TÀI KHOẢN HỢP LỆ
 *=================================================================
 * Module   : Authentication - Register
 * Priority : HIGH
 * Type     : Functional Test
 * Mô tả   : Đăng ký tài khoản mới với đầy đủ thông tin hợp lệ
 * Expected : Redirect về trang Flash Sale, hiển thị "Xin chào" 
 *            và nút "Đăng xuất"
 *=================================================================
 * Precondition: Email chưa tồn tại trong DB
 *================================================================*/

// ── Bước 1: Mở trình duyệt, vào trang Đăng ký ──
WebUI.openBrowser('')
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
WebUI.verifyTextPresent('Tạo tài khoản', false)

// ── Bước 2: Nhập thông tin đăng ký hợp lệ (email unique) ──
String uniqueEmail = 'katalon_' + System.currentTimeMillis() + '@test.com'

WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), GlobalVariable.TEST_NAME)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), uniqueEmail)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), GlobalVariable.TEST_PASSWORD)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), GlobalVariable.TEST_PASSWORD)

// ── Bước 3: Bấm nút Đăng ký ──
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// ── Bước 4: Verify đăng ký thành công ──
// Sau khi đăng ký thành công → redirect về trang Flash Sale
WebUI.verifyTextPresent('Đăng ký tài khoản thành công', false)
WebUI.verifyTextPresent('Tạo Flash Sale Mới', false)

// ── Bước 5: Verify đã đăng nhập tự động ──
WebUI.verifyTextPresent('Xin chào', false)
WebUI.verifyTextPresent('Đăng xuất', false)

// ── Bước 6: Đăng xuất để clean state ──
WebUI.click(findTestObject('Object Repository/Page_FlashSale/btn_DangXuat'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.closeBrowser()
