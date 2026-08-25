import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import internal.GlobalVariable

/*=================================================================
 * TC05: ĐĂNG XUẤT
 *=================================================================
 * Module   : Authentication - Logout
 * Priority : HIGH
 * Type     : Functional Test
 * Mô tả   : Đăng nhập → Đăng xuất → Verify session bị hủy
 *=================================================================
 * Precondition: Tài khoản test đã tồn tại
 *================================================================*/

WebUI.openBrowser('')

// ── Bước 1: Đăng nhập trước ──
WebUI.navigateToUrl(GlobalVariable.LOGIN_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), GlobalVariable.TEST_EMAIL)
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), GlobalVariable.TEST_PASSWORD)
WebUI.click(findTestObject('Object Repository/Page_Login/btn_DangNhap'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Verify đã đăng nhập thành công
WebUI.verifyTextPresent('Đăng xuất', false)

// ── Bước 2: Click nút Đăng xuất ──
WebUI.click(findTestObject('Object Repository/Page_FlashSale/btn_DangXuat'))
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// ── Bước 3: Verify redirect về trang Login ──
WebUI.verifyTextPresent('Đăng nhập', false)
WebUI.verifyTextPresent('Bạn đã đăng xuất', false)

// ── Bước 4: Verify session đã hủy ──
// Truy cập lại trang Flash Sale → không còn hiện nút Đăng xuất
WebUI.navigateToUrl(GlobalVariable.FLASH_SALE_URL)
WebUI.waitForPageLoad(GlobalVariable.TIMEOUT)

// Route flash-sale không có middleware auth nên vẫn vào được
// Nhưng không hiện "Xin chào" và nút "Đăng xuất", thay bằng "Đăng nhập"
WebUI.verifyTextPresent('Đăng nhập', false)

WebUI.closeBrowser()
