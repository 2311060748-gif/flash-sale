import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import internal.GlobalVariable

/*=================================================================
 * TC03: ĐĂNG NHẬP HỢP LỆ
 *=================================================================
 * Module   : Authentication - Login
 * Priority : HIGH
 * Type     : Functional Test
 * Mô tả   : Đăng nhập bằng email & mật khẩu đúng
 * Expected : Redirect về trang Flash Sale, hiển thị "Xin chào" 
 *            và nút "Đăng xuất"
 *=================================================================
 * Precondition: Tài khoản test đã tồn tại (chạy TC01 trước)
 *================================================================*/

WebUI.openBrowser('')

// ── Bước 1: Tạo tài khoản trước (đảm bảo tồn tại) ──
WebUI.navigateToUrl(GlobalVariable.REGISTER_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Name'), GlobalVariable.TEST_NAME)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Email'), GlobalVariable.TEST_EMAIL)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_Password'), GlobalVariable.TEST_PASSWORD)
WebUI.setText(findTestObject('Object Repository/Page_Register/input_PasswordConfirmation'), GlobalVariable.TEST_PASSWORD)
WebUI.click(findTestObject('Object Repository/Page_Register/btn_DangKy'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Đăng xuất nếu đăng ký thành công (hoặc bỏ qua nếu email đã tồn tại)
try {
    WebUI.click(findTestObject('Object Repository/Page_FlashSale/btn_DangXuat'))
    WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
} catch (Exception e) {
    // Email đã tồn tại → redirect lại Register với lỗi → bỏ qua
    WebUI.comment('Tài khoản test đã tồn tại, tiếp tục test Login')
}

// ── Bước 2: Vào trang Đăng nhập ──
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)
WebUI.verifyTextPresent('Đăng nhập', false)

// ── Bước 3: Nhập email & mật khẩu đúng ──
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), GlobalVariable.TEST_EMAIL)
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), GlobalVariable.TEST_PASSWORD)

// ── Bước 4: Bấm Đăng nhập ──
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// ── Bước 5: Verify đăng nhập thành công ──
WebUI.verifyTextPresent('Tạo Flash Sale Mới', false)
WebUI.verifyTextPresent('Xin chào', false)
WebUI.verifyTextPresent('Đăng xuất', false)

// ── Cleanup: Đăng xuất ──
WebUI.click(findTestObject('Object Repository/Page_FlashSale/btn_DangXuat'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.closeBrowser()
